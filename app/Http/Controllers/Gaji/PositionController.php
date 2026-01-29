<?php

namespace App\Http\Controllers\Gaji;

use App\Http\Controllers\Controller;
use App\Models\Gaji\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PositionController extends Controller
{
    /**
     * Tampilkan daftar sumber daya (GET /gaji/positions)
     * Mengembalikan JSON, mendukung filter pencarian.
     */
    public function index(Request $request)
    {
        // Query builder untuk Jabatan
        $positions = Position::query();

        $positions->orderBy('level', 'asc');

        $data = $positions->get();

        $data = $data->map(function ($department, $index) {
            // Tambahkan kolom 'nomor' (atau 'no') ke objek departemen
            $department->nomor = $index + 1;
            return $department;
        });

        return response()->json($data, 200);
    }

    /**
     * Simpan sumber daya yang baru dibuat (POST /gaji/positions)
     * Mengembalikan JSON.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:gaji_positions,name|max:100',
            'level' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $position = Position::create($request->all());
            return response()->json([
                'message' => 'Jabatan berhasil ditambahkan.',
                'data' => $position
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan Jabatan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tampilkan sumber daya yang ditentukan (GET /gaji/positions/{position})
     * Mengembalikan JSON.
     */
    public function show(Position $position)
    {
        // Model Binding (dengan HasHashid) akan menangani Hash ID
        return response()->json($position, 200);
    }


    /**
     * Perbarui sumber daya yang ditentukan (PUT/PATCH /gaji/positions/{position})
     * Mengembalikan JSON.
     */
    public function update(Request $request, Position $position)
    {
        $validator = Validator::make($request->all(), [
            // Nama unik kecuali untuk dirinya sendiri
            'name' => 'required|max:100|unique:gaji_positions,name,' . $position->id,
            'level' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $position->update($request->all());
            return response()->json([
                'message' => 'Jabatan berhasil diperbarui.',
                'data' => $position
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui Jabatan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus sumber daya yang ditentukan (DELETE /gaji/positions/{position})
     * Mengembalikan JSON.
     */
    public function destroy(Position $position)
    {
        // Peringatan: Cek apakah ada karyawan yang terkait
        if ($position->employees()->exists()) {
            return response()->json([
                'message' => 'Gagal menghapus. Jabatan ini masih memiliki Karyawan terkait.',
            ], 409); // Conflict
        }

        $position->delete();
        return response()->json(['message' => 'Jabatan berhasil dihapus.'], 200);
    }
}
