<?php

namespace App\Http\Controllers\Gaji;

use App\Http\Controllers\Controller;
use App\Models\Gaji\PayrollHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PayrollHistoryController extends Controller
{
    /**
     * Tampilkan daftar sumber daya (GET /gaji/payroll-histories)
     * Mengembalikan JSON, mendukung filter pencarian kompleks.
     */
    public function index(Request $request)
    {
        // Query builder dengan relasi Karyawan
        $histories = PayrollHistory::with('employee');

        // 1. FILTER: Berdasarkan Karyawan (employee_id)
        if ($request->has('employee_id') && $request->employee_id != '') {
            $histories->where('employee_id', $request->employee_id);
        }

        // 2. FILTER: Berdasarkan Bulan (month)
        if ($request->has('month') && $request->month != '') {
            $histories->where('month', $request->month);
        }

        // 3. FILTER: Berdasarkan Tahun (year)
        if ($request->has('year') && $request->year != '') {
            $histories->where('year', $request->year);
        }

        // 4. FILTER: Sorting (diurutkan berdasarkan Tahun dan Bulan)
        $histories->orderBy('year', 'desc')->orderBy('month', 'desc');

        $data = $histories->get();

        return response()->json($data, 200);
    }

    /**
     * Simpan sumber daya yang baru dibuat (POST /gaji/payroll-histories)
     * Biasanya hanya untuk entri/koreksi manual.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => [
                'required',
                'exists:gaji_employees,id',
                // Aturan unik: Satu karyawan hanya boleh memiliki satu slip gaji per bulan/tahun.
                Rule::unique('gaji_payroll_history')->where(function ($query) use ($request) {
                    return $query->where('month', $request->month)
                        ->where('year', $request->year);
                }),
            ],
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000', // Sesuaikan batas tahun
            'gross_salary' => 'required|numeric|min:0',
            'total_deductions' => 'required|numeric|min:0',
            'net_salary' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $history = PayrollHistory::create($request->all());

            return response()->json([
                'message' => 'Riwayat Gaji berhasil ditambahkan (Manual).',
                'data' => $history->load('employee')
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan Riwayat Gaji.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tampilkan sumber daya yang ditentukan (GET /gaji/payroll-histories/{history})
     * Mengembalikan JSON.
     */
    public function show(PayrollHistory $history)
    {
        // Memuat karyawan dan semua detail komponen gaji
        return response()->json($history->load(['employee', 'componentHistories.component']), 200);
    }

    /**
     * Perbarui sumber daya yang ditentukan (PUT/PATCH /gaji/payroll-histories/{history})
     * Mengembalikan JSON.
     */
    public function update(Request $request, PayrollHistory $history)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => [
                'required',
                'exists:gaji_employees,id',
                // Aturan unik, kecuali untuk dirinya sendiri
                Rule::unique('gaji_payroll_history')
                    ->ignore($history->id)
                    ->where(function ($query) use ($request) {
                        return $query->where('month', $request->month)
                            ->where('year', $request->year);
                    }),
            ],
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000',
            'gross_salary' => 'required|numeric|min:0',
            'total_deductions' => 'required|numeric|min:0',
            'net_salary' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $history->update($request->all());

            return response()->json([
                'message' => 'Riwayat Gaji berhasil diperbarui.',
                'data' => $history->load('employee')
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui Riwayat Gaji.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus sumber daya yang ditentukan (DELETE /gaji/payroll-histories/{history})
     * Mengembalikan JSON.
     */
    public function destroy(PayrollHistory $history)
    {
        try {
            // Jika ada detail komponen terkait, mereka akan dihapus melalui cascade (jika diatur di migrasi)
            $history->delete();
            return response()->json(['message' => 'Riwayat Gaji berhasil dihapus.'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus Riwayat Gaji.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // ----------------------------------------------------------------------
    // CUSTOM METHOD: GENERATE / CALCULATION
    // ----------------------------------------------------------------------

    /**
     * Menangani proses perhitungan dan pembuatan Riwayat Gaji massal.
     * (POST /gaji/payroll-histories/generate)
     */
    public function generatePayroll(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $month = $request->month;
        $year = $request->year;

        // Cek duplikasi
        if (PayrollHistory::where('month', $month)->where('year', $year)->exists()) {
            return response()->json([
                'message' => "Proses gagal: Riwayat Gaji untuk periode $month/$year sudah ada. Hapus data lama atau gunakan endpoint update.",
            ], 409); // Conflict
        }

        try {
            DB::beginTransaction();

            /*
            // --- LOGIKA PERHITUNGAN Gaji Karyawan ---

            // 1. Ambil semua karyawan yang aktif.
            $employees = \App\Models\Gaji\Employee::where('is_active', true)->get();
            
            $results = [];

            foreach ($employees as $employee) {
                // Asumsi: Panggil service/class perhitungan gaji di sini
                // $calculatedData = PayrollService::calculate($employee, $month, $year);

                // 2. Buat entri di PayrollHistory
                // $history = PayrollHistory::create([
                //     'employee_id' => $employee->id,
                //     'month' => $month,
                //     'year' => $year,
                //     'gross_salary' => $calculatedData['gross'],
                //     'total_deductions' => $calculatedData['deductions'],
                //     'net_salary' => $calculatedData['net'],
                // ]);

                // 3. Buat entri di PayrollComponentHistory
                // foreach ($calculatedData['components'] as $component) {
                //     $history->componentHistories()->create($component);
                // }
                
                // $results[] = $history;
            }
            */

            DB::commit();

            return response()->json([
                'message' => "Simulasi: Perhitungan Gaji massal untuk periode $month/$year berhasil dipicu.",
                'status' => 'Calculation logic placeholder',
                // 'generated_records' => count($results) // Jika diaktifkan
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Gagal memproses perhitungan Gaji massal.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
