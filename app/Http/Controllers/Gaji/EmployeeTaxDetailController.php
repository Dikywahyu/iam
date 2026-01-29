<?php

namespace App\Http\Controllers\Gaji;

use App\Http\Controllers\Controller;
use App\Models\Gaji\EmployeeTaxDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeTaxDetailController extends Controller
{
    /**
     * Tampilkan daftar sumber daya (GET /gaji/employee-tax-details)
     * Mengembalikan JSON, mendukung filter pencarian.
     */
    public function index(Request $request)
    {
        // Query builder untuk Detail Pajak
        $details = EmployeeTaxDetail::with('employee');

        if ($request->has('ptkp_status') && $request->ptkp_status != '') {
            $details->where('ptkp_status', $request->ptkp_status);
        }

        $details->orderBy('employee_id', 'asc');

        $data = $details->get();

        return response()->json($data, 200);
    }

    /**
     * Simpan sumber daya yang baru dibuat (POST /gaji/employee-tax-details)
     * Mengembalikan JSON.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:gaji_employees,id|unique:gaji_employee_tax_details,employee_id',
            'npwp' => 'nullable|string|max:50|unique:gaji_employee_tax_details,npwp',
            'ptkp_status' => 'required|in:TK/0,K/0,K/1,K/2,K/3,KI/0,KI/1,KI/2,KI/3',
            'start_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $detail = EmployeeTaxDetail::create($request->all());
            return response()->json([
                'message' => 'Detail Pajak Karyawan berhasil ditambahkan.',
                'data' => $detail->load('employee')
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan Detail Pajak.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tampilkan sumber daya yang ditentukan (GET /gaji/employee-tax-details/{detail})
     * Mengembalikan JSON.
     */
    public function show(EmployeeTaxDetail $detail)
    {
        // Model Binding (dengan HasHashid) akan menangani Hash ID
        return response()->json($detail->load('employee'), 200);
    }

    /**
     * Perbarui sumber daya yang ditentukan (PUT/PATCH /gaji/employee-tax-details/{detail})
     * Mengembalikan JSON.
     */
    public function update(Request $request, EmployeeTaxDetail $detail)
    {
        $validator = Validator::make($request->all(), [
            // employee_id harus unik, kecuali untuk dirinya sendiri
            'employee_id' => 'required|exists:gaji_employees,id|unique:gaji_employee_tax_details,employee_id,' . $detail->id,
            // npwp harus unik, kecuali untuk dirinya sendiri
            'npwp' => 'nullable|string|max:50|unique:gaji_employee_tax_details,npwp,' . $detail->id,
            'ptkp_status' => 'required|in:TK/0,K/0,K/1,K/2,K/3,KI/0,KI/1,KI/2,KI/3',
            'start_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $detail->update($request->all());
            return response()->json([
                'message' => 'Detail Pajak Karyawan berhasil diperbarui.',
                'data' => $detail->load('employee')
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui Detail Pajak.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus sumber daya yang ditentukan (DELETE /gaji/employee-tax-details/{detail})
     * Mengembalikan JSON.
     */
    public function destroy(EmployeeTaxDetail $detail)
    {
        try {
            $detail->delete();
            return response()->json(['message' => 'Detail Pajak Karyawan berhasil dihapus.'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus Detail Pajak.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
