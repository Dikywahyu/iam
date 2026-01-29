<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Models\Sarpras\Peminjaman;
use App\Models\Sarpras\AsetIndividual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // Akses oleh Semua Role, namun scope data berbeda
    public function index(Request $request)
    {
        $query = Peminjaman::with('asetIndividual.jenisBarang', 'peminjam');

        // EFISIENSI: Batasi data hanya milik user jika role adalah peminjam
        if (Auth::check() && Auth::user()->role === '') {
            $query->where('user_id_peminjam', Auth::id());
        }

        $peminjaman = $query->latest()->paginate(10);
        return response()->json($peminjaman, 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'aset_individual_hashid' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $aset = AsetIndividual::findByHashid($request->aset_individual_hashid);
        if (!$aset) {
            return response()->json(['message' => 'Aset tidak ditemukan.'], 422);
        }

        $isConflict = Peminjaman::where('aset_individual_id', $aset->id)
            ->where('status', 'Dipinjam') // Cek hanya dengan peminjaman yang masih aktif
            ->where(function ($query) use ($request) {
                // Logika tumpang tindih waktu: (StartA < EndB) AND (EndA > StartB)
                $query->where('tanggal_pinjam', '<', $request->tanggal_kembali_rencana)
                    ->where('tanggal_kembali_rencana', '>', $request->tanggal_pinjam);
            })
            ->exists();

        if ($isConflict) {
            return response()->json(['message' => 'Aset sudah dipesan pada rentang waktu yang tumpang tindih.'], 409);
        }

        try {
            DB::transaction(function () use ($request, $aset) {
                Peminjaman::create([
                    'aset_individual_id' => $aset->id,
                    'user_id_peminjam' => Auth::id(),
                    'tanggal_pinjam' => $request->tanggal_pinjam,
                    'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
                    'jumlah_pinjam' => 1, // Selalu 1 karena berbasis aset individual
                    'status' => 'Dipinjam',
                ]);

                // Update status aset menjadi Dipinjam
                // $aset->update(['status_aset' => 'Dipinjam']);
            });

            return response()->json(['message' => 'Peminjaman berhasil diajukan.'], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal dalam transaksi Peminjaman.'], 500);
        }
    }

    // Method Update untuk proses pengembalian (hanya diakses oleh Petugas Sarpras)
    public function update(Request $request, string $hashid)
    {
        // Otorisasi: Pastikan hanya Petugas Sarpras yang bisa mengubah status
        // if (Auth::user()->role !== 'petugas_sarpras') { abort(403); } 

        $id = Peminjaman::decodeHashid($hashid);
        $peminjaman = Peminjaman::find($id);
        if (!$peminjaman) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        if ($peminjaman->status !== 'Dipinjam') {
            return response()->json(['message' => 'Peminjaman sudah selesai atau dibatalkan.'], 409);
        }

        try {
            DB::transaction(function () use ($peminjaman) {
                // 1. Tandai Peminjaman Selesai
                $peminjaman->update([
                    'tanggal_kembali_aktual' => now()->toDateString(),
                    'status' => 'Dikembalikan',
                ]);

                // 2. Kembalikan status aset menjadi Tersedia
                // $peminjaman->asetIndividual->update(['status_aset' => 'Tersedia']);

                // Cek denda/kerusakan opsional di sini
            });

            return response()->json(['message' => 'Pengembalian aset berhasil dicatat.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mencatat pengembalian.'], 500);
        }
    }

    public function show(string $hashid)
    {
        $id = Peminjaman::decodeHashid($hashid);

        // 1. Cari data Peminjaman berdasarkan hashid dan eager load relasi
        $peminjaman = Peminjaman::with('asetIndividual.jenisBarang', 'peminjam')
            ->find($id);

        if (!$peminjaman) {
            return response()->json(['message' => 'Data Peminjaman tidak ditemukan.'], 404);
        }



        return response()->json($peminjaman, 200);
    }

    public function destroy(string $hashid)
    {
        $id = Peminjaman::decodeHashid($hashid);
        $peminjaman = Peminjaman::find($id)->first();
        if (!$peminjaman) {
            return response()->json(['message' => 'Data Peminjaman tidak ditemukan.'], 404);
        }

        // Otorisasi: Hanya Petugas/Admin yang boleh menghapus/membatalkan.
        // Jika status sudah selesai, tidak boleh dihapus.
        if ($peminjaman->status !== 'Dipinjam') {
            return response()->json(['message' => 'Transaksi tidak dapat dibatalkan, status sudah ' . $peminjaman->status], 409);
        }

        // Opsional: Batasi pembatalan hanya untuk petugas sarpras
        if (Auth::user()->role !== 'admin' && Auth::user()->role !== 'petugas_sarpras') {
            return response()->json(['message' => 'Anda tidak memiliki izin untuk membatalkan transaksi.'], 403);
        }

        try {
            DB::transaction(function () use ($peminjaman) {
                // 1. Kembalikan status aset menjadi Tersedia sebelum dihapus
                // $peminjaman->asetIndividual->update(['status_aset' => 'Tersedia']);

                // 2. Hapus Transaksi
                $peminjaman->delete();
            });

            return response()->json(['message' => 'Transaksi peminjaman berhasil dibatalkan.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal membatalkan transaksi.', 'error' => $e->getMessage()], 500);
        }
    }
}
