<?php

namespace App\Http\Controllers\Gaji;

use App\Http\Controllers\Controller;
use App\Models\Gaji\PayrollComponentHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PayrollComponentHistoryController extends Controller
{
    /**
     * Tampilkan daftar sumber daya (GET /gaji/payroll-component-histories)
     * Mengembalikan JSON, mendukung filter pencarian.
     */
    public function index(Request $request)
    {
        $histories = PayrollComponentHistory::with(['payrollHistory.employee', 'component']);

        if ($request->has('payroll_history_id') && $request->payroll_history_id != '') {
            $histories->where('payroll_history_id', $request->payroll_history_id);
        }

        if ($request->has('component_id') && $request->component_id != '') {
            $histories->where('component_id', $request->component_id);
        }

        $histories->orderBy('payroll_history_id', 'desc');

        $data = $histories->get();

        return response()->json($data, 200);
    }

    /**
     * Simpan sumber daya yang baru dibuat (POST /gaji/payroll-component-histories)
     * Mengembalikan JSON.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payroll_history_id' => [
                'required',
                'exists:gaji_payroll_history,id',
                // Aturan unik: Satu riwayat gaji (slip) tidak boleh memiliki dua komponen gaji yang sama.
                Rule::unique('gaji_payroll_component_history')->where(function ($query) use ($request) {
                    return $query->where('component_id', $request->component_id);
                }),
            ],
            'component_id' => 'required|exists:gaji_salary_components,id',
            'amount' => 'required|numeric', // Bisa negatif (potongan)
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $historyDetail = PayrollComponentHistory::create($request->all());

            return response()->json([
                'message' => 'Detail Riwayat Gaji berhasil ditambahkan.',
                'data' => $historyDetail->load(['payrollHistory.employee', 'component'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan Detail Riwayat Gaji.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tampilkan sumber daya yang ditentukan (GET /gaji/payroll-component-histories/{historyDetail})
     * Mengembalikan JSON.
     */
    public function show(PayrollComponentHistory $historyDetail)
    {
        // Model Binding (dengan HasHashid) akan menangani Hash ID
        return response()->json($historyDetail->load(['payrollHistory.employee', 'component']), 200);
    }

    /**
     * Perbarui sumber daya yang ditentukan (PUT/PATCH /gaji/payroll-component-histories/{historyDetail})
     * Mengembalikan JSON.
     */
    public function update(Request $request, PayrollComponentHistory $historyDetail)
    {
        $validator = Validator::make($request->all(), [
            'payroll_history_id' => [
                'required',
                'exists:gaji_payroll_history,id',
                // Aturan unik, kecuali untuk dirinya sendiri
                Rule::unique('gaji_payroll_component_history')
                    ->ignore($historyDetail->id)
                    ->where(function ($query) use ($request) {
                        return $query->where('component_id', $request->component_id);
                    }),
            ],
            'component_id' => 'required|exists:gaji_salary_components,id',
            'amount' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $historyDetail->update($request->all());

            return response()->json([
                'message' => 'Detail Riwayat Gaji berhasil diperbarui.',
                'data' => $historyDetail->load(['payrollHistory.employee', 'component'])
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui Detail Riwayat Gaji.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus sumber daya yang ditentukan (DELETE /gaji/payroll-component-histories/{historyDetail})
     * Mengembalikan JSON.
     */
    public function destroy(PayrollComponentHistory $historyDetail)
    {
        $historyDetail->delete();
        return response()->json(['message' => 'Detail Riwayat Gaji berhasil dihapus.'], 200);
    }
}
