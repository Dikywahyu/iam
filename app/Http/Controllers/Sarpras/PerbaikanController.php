<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Models\Sarpras\Perbaikan;
use App\Models\Sarpras\AsetIndividual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PerbaikanController extends Controller
{
    public function index(Request $request)
    {
        $query = Perbaikan::with('asetIndividual.jenisBarang', 'pelapor')->latest();

        // 1. Otorisasi Data Scope
        // Jika bukan Admin/Petugas Sarpras, hanya tampilkan data laporan milik user sendiri
        if (Auth::user()->role === 'peminjam') {
            $query->where('user_id_pelapor', Auth::id());
        }

        // 2. Filter dari Datatables
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $perbaikan = $query->paginate($request->length ?? 10);

        // Asumsi Controller di-format agar JSON sesuai dengan kebutuhan Datatables ServerSide
        return response()->json($perbaikan, 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'aset_individual_hashid' => 'required',
            'deskripsi_kerusakan' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $aset = AsetIndividual::findByHashid($request->aset_individual_hashid);
        if (!$aset) {
            return response()->json(['message' => 'Aset tidak ditemukan.'], 422);
        }

        if ($aset->status_aset == 'Perbaikan') {
            return response()->json(['message' => 'Aset ini sudah dalam proses perbaikan.'], 409);
        }

        try {
            DB::transaction(function () use ($request, $aset) {
                // 1. Catat Permintaan Perbaikan
                Perbaikan::create([
                    'aset_individual_id' => $aset->id,
                    'user_id_pelapor' => Auth::id(),
                    'deskripsi_kerusakan' => $request->deskripsi_kerusakan,
                    'tanggal_permintaan' => now()->toDateString(),
                    'status' => 'Baru',
                ]);

                // 2. Ubah status aset menjadi 'Perbaikan'
                $aset->update(['status_aset' => 'Perbaikan']);
            });

            return response()->json(['message' => 'Laporan perbaikan berhasil diajukan.'], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mengajukan laporan perbaikan.'], 500);
        }
    }

    // Method Update untuk Penyelesaian (Hanya Petugas Sarpras)
    public function update(Request $request, string $hashid)
    {
        // Otorisasi: Pastikan hanya Petugas Sarpras yang bisa menyelesaikan
        // if (Auth::user()->role !== 'petugas_sarpras') { abort(403); } 
        $id = Perbaikan::decodeHashid($hashid);
        $perbaikan = Perbaikan::with('asetIndividual')->find($id);
        if (!$perbaikan) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'biaya' => 'required|numeric|min:0',
            'kondisi_aset_setelah' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
        ]);

        if ($perbaikan->status !== 'Baru' && $perbaikan->status !== 'Diproses') {
            return response()->json(['message' => 'Perbaikan sudah selesai.'], 409);
        }

        try {
            DB::transaction(function () use ($request, $perbaikan) {
                // 1. Tandai Perbaikan Selesai
                $perbaikan->update([
                    'biaya' => $request->biaya,
                    'tanggal_selesai' => now()->toDateString(),
                    'status' => 'Selesai',
                ]);

                // 2. Update status dan kondisi Aset Individual
                $perbaikan->asetIndividual->update([
                    'status_aset' => 'Tersedia', // Kembali ke Tersedia
                    'kondisi' => $request->kondisi_aset_setelah,
                ]);
            });

            return response()->json(['message' => 'Perbaikan berhasil diselesaikan.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mencatat penyelesaian perbaikan.'], 500);
        }
    }

    public function show(string $hashid)
    {
        $id = Perbaikan::decodeHashid($hashid);
        // Cari data Perbaikan dan eager load relasi
        $perbaikan = Perbaikan::with('asetIndividual.jenisBarang', 'pelapor')
            ->find($id);

        if (!$perbaikan) {
            return response()->json(['message' => 'Data Laporan Perbaikan tidak ditemukan.'], 404);
        }

        // Otorisasi: Petugas/Admin boleh melihat semua. Peminjam hanya boleh melihat miliknya.
        if (Auth::user()->role === 'peminjam' && $perbaikan->user_id_pelapor !== Auth::id()) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        return response()->json($perbaikan, 200);
    }

    public function destroy(string $hashid)
    {
        $perbaikan = Perbaikan::findByHashid($hashid)->first();
        if (!$perbaikan) {
            return response()->json(['message' => 'Data Laporan Perbaikan tidak ditemukan.'], 404);
        }

        // Hanya laporan berstatus 'Baru' yang boleh dibatalkan/dihapus
        if ($perbaikan->status !== 'Baru') {
            return response()->json(['message' => 'Laporan tidak dapat dibatalkan karena sudah berstatus: ' . $perbaikan->status], 409);
        }

        // Otorisasi: Petugas/Admin, atau Pelapor yang mengajukan sendiri.
        if (Auth::user()->role === 'peminjam' && Auth::id() !== $perbaikan->user_id_pelapor) {
            return response()->json(['message' => 'Anda tidak memiliki izin untuk membatalkan laporan ini.'], 403);
        }

        try {
            DB::transaction(function () use ($perbaikan) {
                // 1. Kembalikan status aset dari 'Perbaikan' menjadi 'Tersedia'
                $perbaikan->asetIndividual->update(['status_aset' => 'Tersedia']);

                // 2. Hapus Transaksi
                $perbaikan->delete();
            });

            return response()->json(['message' => 'Laporan perbaikan berhasil dibatalkan.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal membatalkan laporan.', 'error' => $e->getMessage()], 500);
        }
    }
}
