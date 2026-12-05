<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\KaryawanPendidikan;
use App\Models\Kepegawaian\KaryawanKeluarga;
use Illuminate\Support\Facades\Validator;

class KaryawanDetailController extends Controller
{
    // ==================== PENDIDIKAN ====================
    
    public function storePendidikan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'karyawan_id'    => 'required|exists:karyawan,id',
            'jenjang'        => 'required|string|max:50',
            'nama_institusi' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $pendidikan = KaryawanPendidikan::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Riwayat pendidikan berhasil ditambahkan!',
            'data' => $pendidikan
        ]);
    }

    public function destroyPendidikan($id)
    {
        $pendidikan = KaryawanPendidikan::find($id);
        if (!$pendidikan) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $pendidikan->delete();
        return response()->json(['status' => 'success', 'message' => 'Riwayat pendidikan berhasil dihapus!']);
    }

    // ==================== KELUARGA ====================

    public function storeKeluarga(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'karyawan_id' => 'required|exists:karyawan,id',
            'nama'        => 'required|string|max:255',
            'hubungan'    => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $keluarga = KaryawanKeluarga::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Data keluarga berhasil ditambahkan!',
            'data' => $keluarga
        ]);
    }

    public function destroyKeluarga($id)
    {
        $keluarga = KaryawanKeluarga::find($id);
        if (!$keluarga) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $keluarga->delete();
        return response()->json(['status' => 'success', 'message' => 'Data keluarga berhasil dihapus!']);
    }
}