<?php

namespace App\Http\Controllers\Gaji;

use App\Http\Controllers\Controller;
use App\Models\Gaji\PayrollInput;
use App\Models\Gaji\Employee; // Untuk decoding employee_id
use App\Models\Gaji\PayrollPeriod; // Untuk decoding period_id
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PayrollInputImport; // Pastikan namespace ini benar

class PayrollInputController extends Controller
{
    /**
     * Tampilkan daftar sumber daya (GET /gaji/payroll-inputs)
     * Mendukung filter berdasarkan Karyawan dan Periode.
     */
    public function index(Request $request)
    {
        $inputs = PayrollInput::with(['employee', 'period']);

        // 1. FILTER BERDASARKAN EMPLOYEE_ID (Hash ID)
        if ($request->has('employee_id') && $request->employee_id != '') {
            $employeeId = Employee::decodeHashid($request->employee_id);
            if ($employeeId) {
                $inputs->where('employee_id', $employeeId);
            } else {
                return response()->json([], 200);
            }
        }

        // 2. FILTER BERDASARKAN PERIOD_ID (Hash ID)
        if ($request->has('period_id') && $request->period_id != '') {
            $periodId = PayrollPeriod::decodeHashid($request->period_id);
            if ($periodId) {
                $inputs->where('period_id', $periodId);
            } else {
                return response()->json([], 200);
            }
        }

        // 3. Sorting (Input paling baru)
        $inputs->orderBy('created_at', 'desc');

        $data = $inputs->get();

        return response()->json($data, 200);
    }

    /**
     * Simpan sumber daya yang baru dibuat (POST /gaji/payroll-inputs)
     */
    public function store(Request $request)
    {
        $data = $request->all();

        // 1. DECODING HASH ID
        $data['employee_id'] = Employee::decodeHashid($request->input('employee_id')) ?? 0;
        $data['period_id'] = PayrollPeriod::decodeHashid($request->input('period_id')) ?? 0;

        // 2. VALIDASI MENGGUNAKAN DATA YANG SUDAH DI-DECODE
        $validator = Validator::make($data, [
            'employee_id' => [
                'required',
                'exists:gaji_employees,id',
                // Aturan unik: employee_id, period_id, dan variable_key harus unik
                Rule::unique('gaji_payroll_inputs')->where(function ($query) use ($data) {
                    return $query->where('period_id', $data['period_id'])
                        ->where('variable_key', $data['variable_key']);
                }),
            ],
            'period_id' => 'required|exists:gaji_payroll_periods,id',
            'variable_key' => 'required|string|max:50',
            'value' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Cek: Pastikan periode belum ditutup
            $period = PayrollPeriod::find($data['period_id']);
            if ($period && $period->is_closed) {
                return response()->json(['message' => 'Gagal: Periode gaji sudah dikunci/ditutup.'], 403);
            }

            $input = PayrollInput::create($data); // Gunakan $data yang sudah di-decode

            return response()->json([
                'message' => 'Input variabel gaji berhasil ditambahkan.',
                'data' => $input->load(['employee', 'period'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menyimpan input variabel.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Tampilkan sumber daya yang ditentukan (GET /gaji/payroll-inputs/{input})
     */
    public function show(PayrollInput $input)
    {
        // Model Binding (dengan Hashid) menangani decoding URL
        return response()->json($input->load(['employee', 'period']), 200);
    }

    /**
     * Perbarui sumber daya yang ditentukan (PUT/PATCH /gaji/payroll-inputs/{input})
     */
    public function update(Request $request, PayrollInput $input)
    {
        $data = $request->all();
        $inputIdToIgnore = $input->id;

        // 1. DECODING HASH ID
        $data['employee_id'] = Employee::decodeHashid($request->input('employee_id')) ?? 0;
        $data['period_id'] = PayrollPeriod::decodeHashid($request->input('period_id')) ?? 0;

        // 2. VALIDASI
        $validator = Validator::make($data, [
            'employee_id' => [
                'required',
                'exists:gaji_employees,id',
                // Aturan unik, kecuali dirinya sendiri
                Rule::unique('gaji_payroll_inputs')->ignore($inputIdToIgnore)->where(function ($query) use ($data) {
                    return $query->where('period_id', $data['period_id'])
                        ->where('variable_key', $data['variable_key']);
                }),
            ],
            'period_id' => 'required|exists:gaji_payroll_periods,id',
            'variable_key' => 'required|string|max:50',
            'value' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Cek: Pastikan periode belum ditutup sebelum update
            if ($input->period->is_closed) {
                return response()->json(['message' => 'Gagal: Periode gaji sudah dikunci/ditutup.'], 403);
            }

            $input->update($data); // Gunakan $data yang sudah di-decode

            return response()->json([
                'message' => 'Input variabel gaji berhasil diperbarui.',
                'data' => $input->load(['employee', 'period'])
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui input variabel.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Hapus sumber daya yang ditentukan (DELETE /gaji/payroll-inputs/{input})
     */
    public function destroy(PayrollInput $input)
    {
        try {
            // Cek: Pastikan periode belum ditutup sebelum delete
            if ($input->period->is_closed) {
                return response()->json(['message' => 'Gagal: Periode gaji sudah dikunci/ditutup.'], 403);
            }

            $input->delete();
            return response()->json(['message' => 'Input variabel gaji berhasil dihapus.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus input variabel.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Mengelola proses impor massal data input variabel dari Excel/CSV.
     * (POST /gaji/payroll-inputs/import)
     */
    public function import(Request $request)
    {
        // 1. Dekode Hash ID dan Ganti Nilai Request
        $numericPeriodId = PayrollPeriod::decodeHashid($request->input('period_id')) ?? 0;
        $request->merge(['period_id' => $numericPeriodId]);

        // 2. Jalankan Validasi
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:xlsx,xls,csv',
            'period_id' => 'required|integer|exists:gaji_payroll_periods,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 3. --- LAKUKAN PROSES IMPORT YANG SEBENARNYA ---

        try {
            $periodId = $request->integer('period_id'); // Ambil ID numerik yang sudah divalidasi

            // PENTING: Jalankan proses import dengan melewatkan $periodId
            // dan file yang diunggah.
            Excel::import(new PayrollInputImport($periodId), $request->file('file'));

            // Response Sukses (Status 200)
            return response()->json([
                'message' => 'Impor data variabel gaji berhasil diselesaikan!',
                'period_id' => $periodId
            ], 200);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            // Tangani error validasi dari dalam file Excel (misalnya, data NIK/KEY yang kosong)
            return response()->json([
                'message' => 'Gagal memproses impor karena data dalam file Excel tidak valid.',
                'errors' => $e->failures()
            ], 422);
        } catch (\Illuminate\Database\QueryException $e) {
            // Tangani error database (misalnya, NIK ditemukan tapi tipe data salah saat insert)
            \Log::error("DB Import Error: " . $e->getMessage());
            return response()->json([
                'message' => 'Gagal memproses impor. Terjadi kesalahan database.',
                'error' => $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            // Tangani error umum lainnya
            \Log::error("General Import Error: " . $e->getMessage());
            return response()->json([
                'message' => 'Gagal memproses impor. Terjadi kesalahan tak terduga.',
                'error' => $e->getMessage()
            ], 500);
        }

        // Hapus baris di bawah ini karena sudah digantikan oleh logika try/catch di atas
        // return response()->json(['message' => 'File impor diterima. Logika pemrosesan akan dimulai.'], 202);
    }
}
