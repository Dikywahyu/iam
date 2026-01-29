<?php

namespace App\Http\Controllers\Surat;

use App\Http\Controllers\Controller;
use App\Models\Surat\PengajuanSurat;
use App\Models\Surat\JenisSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanSuratController extends Controller
{
    /**
     * Menampilkan daftar pengajuan untuk DataTable
     */
    public function index()
    {
        // Mengambil data dengan relasi jenisSurat dan user
        $data = PengajuanSurat::with(['jenisSurat', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['data' => $data]);
    }

    /**
     * Menyimpan pengajuan surat baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_surat_id' => 'required',
            'data_input'     => 'required|array', // Validasi inputan dinamis
        ]);

        try {
            $pengajuan = PengajuanSurat::create([
                'user_id'        => Auth::id(), // Menggunakan ID user yang login
                'jenis_surat_id' => $request->jenis_surat_id,
                'data_input'     => $request->data_input, // Langsung simpan array ke JSON
                'status'         => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan surat berhasil dikirim!',
                'data'    => $pengajuan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengambil detail pengajuan (untuk modal periksa admin)
     */
    public function show($id)
    {
        // Mendukung pencarian via Hashid (dari trait HasHashid Anda)
        $pengajuan = PengajuanSurat::with(['jenisSurat', 'user'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $pengajuan
        ]);
    }

    /**
     * Membatalkan pengajuan (Hanya jika masih pending)
     */
    public function destroy($id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);

        if (!$pengajuan->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Surat sudah diproses dan tidak bisa dibatalkan.'
            ], 422);
        }

        $pengajuan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil dihapus.'
        ]);
    }
}
