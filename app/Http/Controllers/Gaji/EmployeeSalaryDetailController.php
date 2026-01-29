<?php

namespace App\Http\Controllers\Gaji;

use App\Http\Controllers\Controller;
use App\Models\Gaji\EmployeeSalaryDetail;
use App\Models\Gaji\Employee;
use App\Models\Gaji\SalaryComponent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EmployeeSalaryDetailController extends Controller
{
    /**
     * Tampilkan daftar sumber daya (GET /gaji/employee-salary-details)
     * Mengembalikan JSON, mendukung filter pencarian kompleks.
     */
    public function index(Request $request)
    {
        // Query builder dengan relasi penting
        $details = EmployeeSalaryDetail::with(['employee', 'component']);

        if ($request->has('employee_id') && $request->employee_id != '') {
            $employeeHash = $request->employee_id;
            // Gunakan Model Employee untuk decoding
            $employeeId = Employee::decodeHashid($employeeHash);

            if ($employeeId) {
                $details->where('employee_id', $employeeId);
            } else {
                // Jika decoding gagal, kembalikan array kosong
                return response()->json([], 200);
            }
        }

        if ($request->has('component_id') && $request->component_id != '') {
            $componentHash = $request->component_id;
            // Gunakan Model SalaryComponent untuk decoding
            $componentId = SalaryComponent::decodeHashid($componentHash);

            if ($componentId) {
                $details->where('component_id', $componentId);
            } else {
                // Jika decoding gagal, kembalikan array kosong
                return response()->json([], 200);
            }
        }

        $details->orderBy('effective_date', 'asc');

        $data = $details->get();

        return response()->json($data, 200);
    }

    /**
     * Simpan sumber daya yang baru dibuat (POST /gaji/employee-salary-details)
     * Mengembalikan JSON.
     */
    public function store(Request $request)
    {
        // 1. DUPLIKASI DATA REQUEST
        $data = $request->all();

        // 2. DECODING HASH ID UNTUK FOREIGN KEY

        // A. Decode employee_id
        $employeeHash = $request->input('employee_id');
        $data['employee_id'] = $employeeHash ? Employee::decodeHashid($employeeHash) : 0;

        // B. Decode component_id
        $componentHash = $request->input('component_id');
        // Gunakan Model yang relevan (SalaryComponent) untuk decoding
        $data['component_id'] = $componentHash ? SalaryComponent::decodeHashid($componentHash) : 0;

        // 3. VALIDASI MENGGUNAKAN DATA YANG SUDAH DI-DECODE ($data)
        $validator = Validator::make($data, [
            'employee_id' => [
                'required',
                // Harus ada di tabel employees
                'exists:gaji_employees,id',
                // Aturan unik: Cek kombinasi employee_id dan component_id
                Rule::unique('gaji_employee_salary_details')->where(function ($query) use ($data) {
                    // $data['component_id'] sekarang berisi ID numerik
                    return $query->where('component_id', $data['component_id']);
                }),
            ],
            // Harus ada di tabel components
            'component_id' => 'required|exists:gaji_salary_components,id',

            'amount' => 'required|numeric|min:0',
            'effective_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 4. PEMBUATAN MODEL MENGGUNAKAN DATA NUMERIK
        try {
            // Gunakan $data yang sudah dimodifikasi (ID numerik)
            $detail = EmployeeSalaryDetail::create($data);

            return response()->json([
                'message' => 'Detail Gaji Karyawan berhasil ditambahkan.',
                // Load relasi menggunakan ID numerik yang benar
                'data' => $detail->load(['employee', 'component'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan Detail Gaji.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tampilkan sumber daya yang ditentukan (GET /gaji/employee-salary-details/{detail})
     * Mengembalikan JSON.
     */
    public function show(EmployeeSalaryDetail $detail)
    {
        // Model Binding (dengan HasHashid) akan menangani Hash ID
        return response()->json($detail->load(['employee', 'component']), 200);
    }

    /**
     * Perbarui sumber daya yang ditentukan (PUT/PATCH /gaji/employee-salary-details/{detail})
     * Mengembalikan JSON.
     */
    public function update(Request $request, EmployeeSalaryDetail $detail)
    {
        // 1. DUPLIKASI DATA REQUEST
        $data = $request->all();

        // 2. DECODING HASH ID UNTUK FOREIGN KEY

        // A. Decode employee_id
        $employeeHash = $request->input('employee_id');
        // Gunakan Model Employee untuk decoding
        $data['employee_id'] = $employeeHash ? Employee::decodeHashid($employeeHash) : 0;

        // B. Decode component_id
        $componentHash = $request->input('component_id');
        // Gunakan Model SalaryComponent untuk decoding
        $data['component_id'] = $componentHash ? SalaryComponent::decodeHashid($componentHash) : 0;

        // 3. VALIDASI MENGGUNAKAN DATA YANG SUDAH DI-DECODE ($data)
        $validator = Validator::make($data, [
            'employee_id' => [
                'required',
                'exists:gaji_employees,id',
                // Aturan unik, kecuali untuk record $detail saat ini
                Rule::unique('gaji_employee_salary_details')
                    ->ignore($detail->id) // Abaikan dirinya sendiri
                    ->where(function ($query) use ($data) {
                        // Cek apakah kombinasi employee_id (numerik) dan component_id (numerik) sudah ada
                        return $query->where('component_id', $data['component_id']);
                    }),
            ],
            // Pastikan component_id yang sudah di-decode ada di database
            'component_id' => 'required|exists:gaji_salary_components,id',

            'amount' => 'required|numeric|min:0',
            'effective_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 4. PEMBARUAN MODEL MENGGUNAKAN DATA NUMERIK
        try {
            // KRUSIAL: Gunakan array $data yang berisi ID numerik untuk update
            $detail->update($data);

            return response()->json([
                'message' => 'Detail Gaji Karyawan berhasil diperbarui.',
                'data' => $detail->load(['employee', 'component'])
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui Detail Gaji.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus sumber daya yang ditentukan (DELETE /gaji/employee-salary-details/{detail})
     * Mengembalikan JSON.
     */
    public function destroy(EmployeeSalaryDetail $detail)
    {
        $detail->delete();
        return response()->json(['message' => 'Detail Gaji Karyawan berhasil dihapus.'], 200);
    }
}
