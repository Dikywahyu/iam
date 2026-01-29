<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Models\Sarpras\PeminjamanRuangan;
use App\Models\Sarpras\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class PeminjamanRuanganController extends Controller
{
    public function index(Request $request)
    {
        // Pengecekan AJAX dan pengembalian View diabaikan di sini, fokus pada API JSON

        $query = PeminjamanRuangan::with('ruangan', 'peminjam')->latest();

        // 1. Otorisasi Data Scope
        // Jika bukan Admin/Petugas Sarpras, hanya tampilkan data milik user sendiri
        if (Auth::user()->role === 'peminjam') {
            $query->where('user_id_peminjam', Auth::id());
        }

        // 2. Filter dari Datatables (Jika ada)
        if ($request->filled('status')) {
            $query->where('status_persetujuan', $request->status);
        }
        if ($request->filled('ruangan_hashid')) {
            $ruanganId = Ruangan::decodeHashid($request->ruangan_hashid);
            if ($ruanganId) {
                $query->where('ruangan_id', $ruanganId);
            }
        }

        // 3. Menggunakan simple paginate (atau manual server-side logic jika perlu)
        $peminjaman = $query->paginate($request->length ?? 10);

        // Asumsi Controller di-format agar JSON sesuai dengan kebutuhan Datatables ServerSide
        return response()->json($peminjaman, 200);
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ruangan_hashid' => 'required',
            'tujuan' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date_format:Y-m-d H:i:s|after_or_equal:now',
            'tanggal_selesai' => 'required|date_format:Y-m-d H:i:s|after:tanggal_mulai',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ruangan = Ruangan::findByHashid($request->ruangan_hashid);
        if (!$ruangan) {
            return response()->json(['message' => 'Ruangan tidak valid.'], 422);
        }

        // --- LOGIKA CEK KONFLIK JADWAL KRITIS ---
        $isConflict = PeminjamanRuangan::where('ruangan_id', $ruangan->id)
            ->where('status_persetujuan', 'Disetujui')
            ->where(function ($query) use ($request) {
                // Cek apakah ada tumpang tindih waktu
                $query->where('tanggal_mulai', '<', $request->tanggal_selesai)
                    ->where('tanggal_selesai', '>', $request->tanggal_mulai);
            })
            ->exists();

        if ($isConflict) {
            return response()->json(['message' => 'Ruangan sudah dipesan pada rentang waktu tersebut.' . $request->tanggal_mulai], 409);
        }
        // ------------------------------------------

        try {
            $peminjamanRuangan = PeminjamanRuangan::create([
                'ruangan_id' => $ruangan->id,
                'user_id_peminjam' => Auth::id(),
                'tujuan' => $request->tujuan,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'status_persetujuan' => 'Menunggu Persetujuan',
            ]);

            return response()->json([
                'message' => 'Permintaan ruangan berhasil diajukan dan menunggu persetujuan.',
                'data' => $peminjamanRuangan
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mengajukan peminjaman ruangan.'], 500);
        }
    }

    public function show(string $hashid)
    {
        $id = PeminjamanRuangan::decodeHashid($hashid);
        // Cari data PeminjamanRuangan dan eager load relasi
        $peminjaman = PeminjamanRuangan::with('ruangan', 'peminjam')
            ->find($id);

        if (!$peminjaman) {
            return response()->json(['message' => 'Data Peminjaman Ruangan tidak ditemukan.'], 404);
        }

        // Otorisasi: Petugas/Admin boleh melihat semua. Peminjam hanya boleh melihat miliknya.
        if (Auth::user()->role === 'peminjam' && $peminjaman->user_id_peminjam !== Auth::id()) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        return response()->json($peminjaman, 200);
    }

    // Method Update untuk Approval (Hanya Petugas Sarpras)
    public function update(Request $request, string $hashid)
    {


        $peminjaman = PeminjamanRuangan::findByHashid($hashid)->first();
        if (!$peminjaman) {
            return response()->json(['message' => 'Data Peminjaman Ruangan tidak ditemukan.'], 404);
        }

        // Validasi Status Persetujuan
        $request->validate([
            'status_persetujuan' => 'required|in:Disetujui,Ditolak',
        ]);

        $newStatus = $request->status_persetujuan;

        // Cek Konflik Lagi sebelum Disetujui (jika ada pengajuan lain yang disetujui di waktu yang sama)
        if ($newStatus === 'Disetujui') {
            $isConflict = PeminjamanRuangan::where('ruangan_id', $peminjaman->ruangan_id)
                ->where('status_persetujuan', 'Disetujui')
                ->where('id', '!=', $peminjaman->id) // Abaikan diri sendiri
                ->where(function ($query) use ($peminjaman) {
                    $query->where('tanggal_mulai', '<', $peminjaman->tanggal_selesai)
                        ->where('tanggal_selesai', '>', $peminjaman->tanggal_mulai);
                })
                ->exists();

            if ($isConflict) {
                return response()->json(['message' => 'Gagal menyetujui. Terjadi konflik jadwal dengan peminjaman lain.'], 409);
            }
        }

        try {
            $peminjaman->update(['status_persetujuan' => $newStatus]);

            return response()->json(['message' => "Persetujuan berhasil diubah menjadi: {$newStatus}."], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui status persetujuan.', 'error' => $e->getMessage()], 500);
        }
    }


    /**
     * Remove the specified resource (Pembatalan Pengajuan).
     */
    public function destroy(string $hashid)
    {
        $peminjaman = PeminjamanRuangan::findByHashid($hashid)->first();
        if (!$peminjaman) {
            return response()->json(['message' => 'Data Peminjaman Ruangan tidak ditemukan.'], 404);
        }

        // Otorisasi: Hanya Petugas/Admin, atau Peminjam yang mengajukan sendiri dan statusnya masih 'Menunggu Persetujuan'.
        $canDelete = (Auth::user()->role === 'Super Admin' || Auth::user()->role === 'petugas_sarpras');
        $canCancelOwn = (Auth::id() === $peminjaman->user_id_peminjam && $peminjaman->status_persetujuan === 'Menunggu Persetujuan');

        if (!$canDelete && !$canCancelOwn) {
            return response()->json(['message' => 'Anda tidak memiliki izin untuk membatalkan pengajuan ini.'], 403);
        }

        if ($peminjaman->status_persetujuan === 'Disetujui') {
            return response()->json(['message' => 'Pengajuan yang sudah disetujui tidak dapat dibatalkan melalui fitur hapus. Hubungi Petugas Sarpras.'], 409);
        }

        try {
            $peminjaman->delete();
            return response()->json(['message' => 'Pengajuan peminjaman ruangan berhasil dibatalkan.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal membatalkan pengajuan.', 'error' => $e->getMessage()], 500);
        }
    }
}
