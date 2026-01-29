<?php

namespace App\Http\Controllers\Gaji;

use App\Http\Controllers\Controller;
use App\Models\Gaji\Employee;
use App\Models\Gaji\Position;
use App\Models\Gaji\Department;
use App\Models\Gaji\PayrollPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter; // Writer berbasis PHP murni   

// 👇 TAMBAHAN BARU UNTUK FUNGSI EMAIL 👇
use Illuminate\Support\Facades\Mail; // Untuk mengirim email
use Vinkla\Hashids\Facades\Hashids; // Untuk decode ID (Wajib, karena di JS Anda menggunakan hashid)
use App\Mail\Gaji\SalarySlipMail; // Class Mailable yang akan Anda buat (Sesuaikan namespace jika perlu)
use Illuminate\Support\Facades\DB; // Untuk transaksi database

class EmployeeController extends Controller
{
    /**
     * Mengirimkan slip gaji via email ke karyawan yang dipilih (Batch Email).
     * Endpoint: POST /gaji/send-salary-slips
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendSalarySlips(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'period_id' => 'required|string',
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'string', // Berisi Hash ID
        ]);

        // 2. Decode Hash ID
        $periodId = PayrollPeriod::decodeHashid($request->period_id) ?? null;

        $employeeIds = collect($request->employee_ids)
            // Gunakan method decodeHashid() yang ada di Model Employee
            ->map(fn($hashid) => Employee::decodeHashid($hashid) ?? null)
            ->filter();

        if (!$periodId || $employeeIds->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'ID Periode atau Karyawan tidak valid.'
            ], 422);
        }

        // 3. Ambil Data Master
        $period = PayrollPeriod::find($periodId);

        if (!$period) {
            return response()->json(['success' => false, 'message' => 'Periode tidak ditemukan.'], 404);
        }

        // Ambil data karyawan yang memiliki email
        $employees = Employee::whereIn('id', $employeeIds)
            ->whereNotNull('email')
            ->get();

        if ($employees->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Tidak ada karyawan yang valid atau memiliki alamat email.'], 404);
        }

        $totalSelected = count($request->employee_ids);
        $sentCount = 0;

        DB::beginTransaction();
        try {
            // 4. Iterasi dan Kirim Email
            foreach ($employees as $employee) {
                // Panggil Mailable Class. Pastikan Anda sudah membuat class SalarySlipMail!
                // Kita akan mengirim objek employee dan period ke dalam Mailable
                Mail::to($employee->email)->send(new SalarySlipMail($employee, $period));
                $sentCount++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Slip gaji berhasil dikirim ke **{$sentCount}** dari **{$totalSelected}** karyawan yang dipilih."
            ]);
        } catch (\Exception $e) {
            DB::rollBack();


            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim email. Silakan coba lagi atau cek log server.'
            ], 500);
        }
    }

    /**
     * Mencetak slip gaji massal berdasarkan period_id dan daftar employee_id dari URL.
     * @param string $period_id Hashid dari periode
     * @param string $employee_ids Hashid karyawan yang dipisahkan koma
     */
    public function cetakSlip($period_id, $employee_ids)
    {
        // 1. Dekode Period ID menggunakan method dari Trait
        // Memanfaatkan Model untuk memanggil method statis decodeHashid
        $numericPeriodId = PayrollPeriod::decodeHashid($period_id);

        if (!$numericPeriodId) {
            // Memberikan pesan error spesifik dari model/route binding
            abort(404, 'ID periode tidak valid atau tidak ditemukan.');
        }

        // 2. Dekode dan Validasi Daftar Employee ID

        // Ubah string employee_ids yang dipisahkan koma menjadi array hashid
        $employeeHashIds = explode(',', $employee_ids);

        // PENTING: Gunakan findManyByHashid() dari Model Employee (yang memiliki trait)
        $employees = Employee::findManyByHashid($employeeHashIds);

        if ($employees->isEmpty()) {
            abort(404, 'Tidak ada karyawan yang valid untuk dicetak.');
        }

        // Ambil ID integer yang valid dari Collection hasil query
        $validEmployeeIds = $employees->pluck('id')->toArray();

        // 3. Query Data Karyawan (Eager Loading dengan Filter Relasi)
        // Kita tidak perlu menggunakan ->whereIn('id', $validEmployeeIds) karena kita sudah
        // mendapatkan Collection $employees di atas. Kita hanya perlu memuat ulang relasi
        // yang difilter (atau menggunakan load() pada Collection yang sudah ada).

        // Gunakan load() pada Collection untuk memuat relasi yang difilter:
        $employees->load([
            'position',
            'department',
            'user',
            'bankDetail',
            'salaryDetail.component',

            // Batasi data payrollInput HANYA untuk periode yang diminta
            'payrollInput' => function ($query) use ($numericPeriodId) {
                $query->where('period_id', $numericPeriodId);
            }
        ]);

        // Opsional: Sortir ulang Collection jika diperlukan
        $employees = $employees->sortBy('nik')->values();

        // 4. Generate PDF
        $period = PayrollPeriod::find($numericPeriodId);
        $periodName = $period ? $period->name : 'Periode Tidak Dikenal';

        $pdf = Pdf::loadView('gaji.cetak.slipgaji', compact('employees', 'period'))
            ->setPaper('A4', 'portrait');

        // 5. Streaming Output
        return $pdf->stream('slip_gaji_' . $periodName . '.pdf');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $numericPeriodId = 0;
        if ($request->has('period_id') && $request->period_id != '') {
            $numericPeriodId = PayrollPeriod::decodeHashid($request->period_id) ?? 0;
        }

        // Mulai query dengan relasi yang sering digunakan
        $employees = Employee::with(['position', 'department', 'feederDosen', 'user', 'bankDetail', 'salaryDetail.component', 'payrollInput' => function ($query) use ($numericPeriodId) {
            // Jika ada numericPeriodId yang valid, terapkan filter.
            if ($numericPeriodId > 0) {
                $query->where('period_id', $numericPeriodId);
            }
            // Jika numericPeriodId 0, relasi payrollInput akan ditarik TANPA filter periode (Semua Input), 
            // ATAU Anda bisa menambahkan $query->where('period_id', 0) untuk memastikan array kosong.

            // Untuk memastikan hanya data periode yang relevan yang ditarik:
            $query->where('period_id', $numericPeriodId > 0 ? $numericPeriodId : -1);
            // Menggunakan -1 jika ID tidak valid, memastikan array kosong ([]).
        }]);

        if ($request->has('position_id') && $request->position_id != '') {
            $positionHashId = $request->position_id;

            $numericDepartmentId = Position::decodeHashid($positionHashId) ?? 0;

            if ($numericDepartmentId > 0) {
                $employees->where('position_id', $numericDepartmentId);
            }
        }

        if ($request->has('department_id') && $request->department_id != '') {
            $departmentHashId = $request->department_id;

            $numericDepartmentId = Department::decodeHashid($departmentHashId) ?? 0;

            if ($numericDepartmentId > 0) {
                $employees->where('department_id', $numericDepartmentId);
            }
        }

        if ($request->has('periode_gaji') && $request->periode_gaji != '') {
            $employees->where('periode_gaji', $request->periode_gaji);
        }


        if ($request->has('is_active') && in_array($request->is_active, [0, 1])) {
            $employees->where('is_active', (bool)$request->is_active);
        }

        $employees->orderBy('nik', 'asc');

        $data = $employees->get();

        $data = $data->map(function ($department, $index) {
            // Tambahkan kolom 'nomor' (atau 'no') ke objek departemen
            $department->nomor = $index + 1;
            return $department;
        });

        return response()->json($data, 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. DUPLIKASI DATA REQUEST
        $data = $request->all();

        // 2. DECODING HASH ID MENGGUNAKAN METHOD DARI TRAIT (dipanggil melalui Model)
        $hashColumns = ['position_id', 'department_id', 'user_id', 'feeder_dosen_id'];

        // Kita menggunakan Model Employee (yang menggunakan Trait HasHashid) untuk mengakses decodeHashid
        foreach ($hashColumns as $column) {
            $hash = $request->input($column);

            if ($hash) {
                // Panggil static method decodeHashid dari Trait melalui Model
                $decodedId = Employee::decodeHashid($hash);

                // Ganti Hash ID dengan ID numerik (atau 0/null jika decoding gagal)
                $data[$column] = $decodedId ?? 0;
            } else {
                // Pastikan nullable field yang kosong tetap null untuk validasi 'nullable'
                if (in_array($column, ['department_id', 'user_id', 'feeder_dosen_id'])) {
                    $data[$column] = null;
                }
            }
        }

        // 3. VALIDASI MENGGUNAKAN DATA YANG SUDAH DI-DECODE ($data)
        $validator = Validator::make($data, [
            // Validasi unik NIK/Email
            'nik' => 'required|unique:gaji_employees,nik|max:50',
            'name' => 'required|string|max:150',
            'email' => 'nullable|unique:gaji_employees,email',
            'indn' => 'nullable|unique:gaji_employees,indn',
            'periode_gaji' => 'required',
            'ket' => 'nullable',
            'wa' => 'nullable|unique:gaji_employees,wa',

            // Validasi 'exists' sekarang akan bekerja pada ID numerik yang sudah di-decode
            'position_id' => 'required|exists:gaji_positions,id',
            'department_id' => 'nullable|exists:gaji_departments,id',
            'user_id' => 'nullable|exists:users,id',

            'is_active' => 'boolean',
            'feeder_dosen_id' => 'nullable|exists:feeder_dosen,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 4. PEMBUATAN MODEL MENGGUNAKAN DATA NUMERIK
        try {
            // Gunakan $data yang sudah bersih (ID numerik)
            $employee = Employee::create($data);

            return response()->json([
                'message' => 'Karyawan berhasil ditambahkan.',
                'data' => $employee->load(['position', 'department'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan Karyawan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        // Memuat semua relasi untuk tampilan detail
        $employee->load([
            'position',
            'department',
            'user',
            'bankDetail',
            'salaryDetail.component',
            'payrollInput',
        ]);

        return response()->json($employee, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        // 1. DUPLIKASI DATA REQUEST
        $data = $request->all();

        // 2. DECODING HASH ID MENGGUNAKAN METHOD DARI TRAIT (dipanggil melalui Model)
        $hashColumns = ['position_id', 'department_id', 'user_id', 'feeder_dosen_id'];

        // Kita menggunakan Model Employee (yang menggunakan Trait HasHashid) untuk mengakses decodeHashid
        foreach ($hashColumns as $column) {
            $hash = $request->input($column);

            if ($hash) {
                // Panggil static method decodeHashid dari Trait melalui Model
                // Hasilnya adalah ID numerik atau null jika gagal
                $decodedId = Employee::decodeHashid($hash);

                // Ganti Hash ID dengan ID numerik (atau 0 jika decoding gagal, yang memicu error 'exists')
                $data[$column] = $decodedId ?? 0;
            } else {
                // Pastikan nullable field yang kosong tetap null (kecuali Anda ingin menyimpan 0)
                if (in_array($column, ['department_id', 'user_id', 'feeder_dosen_id'])) {
                    $data[$column] = null;
                }
            }
        }

        // 3. VALIDASI MENGGUNAKAN DATA YANG SUDAH DI-DECODE ($data)
        $validator = Validator::make($data, [
            // Validasi unik NIK/Email di-bypass untuk record saat ini ($employee->id)
            'nik' => 'required|max:50|unique:gaji_employees,nik,' . $employee->id,
            'name' => 'required|string|max:150',
            'indn' => 'nullable|unique:gaji_employees,indn,' . $employee->id,
            'periode_gaji' => 'required',
            'ket' => 'nullable',
            'email' => 'nullable|unique:gaji_employees,email,' . $employee->id,
            'wa' => 'nullable|unique:gaji_employees,wa,' . $employee->id,

            // Validasi 'exists' sekarang akan bekerja pada ID numerik yang sudah di-decode
            'position_id' => 'required|exists:gaji_positions,id',
            'department_id' => 'nullable|exists:gaji_departments,id',
            'user_id' => 'nullable|exists:users,id',

            'is_active' => 'boolean',
            'feeder_dosen_id' => 'nullable|exists:feeder_dosen,id',
        ]);


        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 4. PERBAIKAN KRUSIAL: UPDATE DENGAN DATA YANG SUDAH DI-DECODE
        try {
            // Gunakan array $data yang berisi ID numerik untuk update
            $employee->update($data); // <-- KOREKSI UTAMA DARI $request->all()

            return response()->json([
                'message' => 'Data Karyawan berhasil diperbarui.',
                'data' => $employee->load(['position', 'department'])
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui data Karyawan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return response()->json(['message' => 'Data Karyawan berhasil dihapus.'], 200);
    }
}
