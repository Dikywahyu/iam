<?php

namespace App\Http\Controllers\Gaji;

use App\Http\Controllers\Controller;
use App\Models\Gaji\SalaryComponent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SalaryComponentController extends Controller
{
    /**
     * Tampilkan daftar sumber daya (GET /gaji/salary-components)
     * Mengembalikan JSON, mendukung filter pencarian kompleks.
     */
    public function index(Request $request)
    {
        // Query builder untuk Komponen Gaji
        $components = SalaryComponent::query();

        // 1. FILTER: Berdasarkan Tipe (ALLOWANCE/DEDUCTION)
        if ($request->has('type') && in_array($request->type, ['ALLOWANCE', 'DEDUCTION'])) {
            $components->where('type', $request->type);
        }

        // 2. FILTER: Berdasarkan Status Kena Pajak
        if ($request->has('is_taxable') && in_array($request->is_taxable, [0, 1])) {
            $components->where('is_taxable', (bool)$request->is_taxable);
        }

        $components->orderBy('name', 'asc');

        $data = $components->get();

        $data = $data->map(function ($department, $index) {
            // Tambahkan kolom 'nomor' (atau 'no') ke objek departemen
            $department->nomor = $index + 1;
            return $department;
        });

        return response()->json($data, 200);
    }

    /**
     * Simpan sumber daya yang baru dibuat (POST /gaji/salary-components)
     * Mengembalikan JSON.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:gaji_salary_components,name|max:100',
            'type' =>  'required',
            'is_taxable' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $component = SalaryComponent::create($request->all());
            return response()->json([
                'message' => 'Komponen Gaji berhasil ditambahkan.',
                'data' => $component
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan Komponen Gaji.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tampilkan sumber daya yang ditentukan (GET /gaji/salary-components/{component})
     * Mengembalikan JSON.
     */
    public function show(SalaryComponent $component)
    {
        // Model Binding (dengan HasHashid) akan menangani Hash ID
        return response()->json($component, 200);
    }

    /**
     * Perbarui sumber daya yang ditentukan (PUT/PATCH /gaji/salary-components/{component})
     * Mengembalikan JSON.
     */
    public function update(Request $request, SalaryComponent $component)
    {
        $validator = Validator::make($request->all(), [
            // Nama unik kecuali untuk dirinya sendiri
            'name' => 'required|max:100|unique:gaji_salary_components,name,' . $component->id,
            'type' =>  'required',
            'is_taxable' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $component->update($request->all());
            return response()->json([
                'message' => 'Komponen Gaji berhasil diperbarui.',
                'data' => $component
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui Komponen Gaji.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus sumber daya yang ditentukan (DELETE /gaji/salary-components/{component})
     * Mengembalikan JSON.
     */
    public function destroy(SalaryComponent $component)
    {
        // Peringatan: Cek apakah komponen ini digunakan di detail gaji karyawan
        if ($component->employeeDetails()->exists()) {
            return response()->json([
                'message' => 'Gagal menghapus. Komponen ini masih terkait dengan Detail Gaji Karyawan.',
            ], 409); // Conflict
        }

        // Cek apakah komponen ini pernah muncul di riwayat gaji
        if ($component->payrollHistory()->exists()) {
            return response()->json([
                'message' => 'Gagal menghapus. Komponen ini pernah digunakan dalam Riwayat Penggajian dan tidak dapat dihapus permanen.',
            ], 409); // Conflict
        }

        $component->delete();
        return response()->json(['message' => 'Komponen Gaji berhasil dihapus.'], 200);
    }
}
