<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\Cuti;
use App\Models\Kepegawaian\Karyawan;
use App\Models\User;
use App\Notifications\PengajuanCutiNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CutiController extends Controller
{
    // Menampilkan halaman utama Cuti
    public function index()
    {
        $user = Auth::user();
    
        // 1. Cek apakah user adalah admin sistem atau kepegawaian
        $isSystemAdmin = $user->hasRole(['Super Admin', 'Kepegawaian']) || $user->level === 'admin';
    
        // 2. Cek apakah user yang login terdaftar sebagai penanggung jawab di tabel pivot unit_kerja_penanggung_jawab
        // Kita bisa mengeceknya langsung melalui relasi atau query ke tabel pivot
        $isUnitPenanggungJawab = \DB::table('unit_kerja_penanggung_jawab')
            ->where('user_id', $user->id)
            ->exists();
    
        // Gabungkan: Seseorang dianggap memiliki hak akses approval jika dia Admin Sistem ATAU Penanggung Jawab Unit
        $isAdmin = $isSystemAdmin || $isUnitPenanggungJawab;
    
        return view('kepegawaian.cuti.index', compact('isAdmin'));
    }

    // Endpoint AJAX untuk mengambil data cuti yang sudah di-filter
    public function getData(Request $request)
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id_login', $user->id)->first();
        $isAdmin = $user->hasRole(['super-admin', 'kepegawaian']) || $user->level === 'admin';
        
        $query = Cuti::with('karyawan');

        // FILTER 1: Berdasarkan Peran & Kepemilikan Data
        if ($isAdmin) {
            // Jika admin dan memilih filter "Hanya Punya Saya"
            if ($request->view_type === 'mine' && $karyawan) {
                $query->where('user_id', $karyawan->user_id);
            }
        } else {
            // Karyawan biasa HANYA bisa melihat datanya sendiri
            $query->where('user_id', $karyawan->user_id ?? '');
        }

        // FILTER 2: Berdasarkan Rentang Waktu (Tanggal Mulai)
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_mulai', [$request->start_date, $request->end_date]);
        }

        $cutis = $query->latest()->get();

        // Format tanggal agar rapi saat dikirim ke frontend AJAX
        $cutis->map(function($item) {
            $item->tanggal_format = date('d-m-Y', strtotime($item->tanggal_mulai)) . ' s/d ' . date('d-m-Y', strtotime($item->tanggal_selesai));
            $item->nama_karyawan = $item->karyawan ? $item->karyawan->first_name . ' ' . ($item->karyawan->last_name ?? '') : '-';
            return $item;
        });

        return response()->json(['data' => $cutis]);
    }
    
    // 1. STORE (Pengajuan Baru)
    public function store(Request $request)
    {
        $request->validate([
            'jenis_cuti'      => 'required|string',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jumlah_hari'     => 'required|integer|min:1',
            'alasan'          => 'required|string'
        ]);

        $karyawan = Karyawan::with('unitKerja.penanggungJawab')
            ->where('user_id_login', Auth::id())
            ->firstOrFail();

        $cuti = Cuti::create([
            'cuti_id'         => 'CT-' . date('Ymd') . rand(100, 999), 
            'user_id'         => $karyawan->user_id,
            'jenis_cuti'      => $request->jenis_cuti,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jumlah_hari'     => $request->jumlah_hari,
            'alasan'          => $request->alasan,
            'status'          => 'Pending'
        ]);

        // ================= NOTIFIKASI KE PENANGGUNG JAWAB =================
        $daftarPenanggungJawab = $karyawan->unitKerja->penanggungJawab ?? collect();

        foreach ($daftarPenanggungJawab as $userPJ) {
            if ($userPJ && isset($userPJ->id)) {
                $userPJ->notify(new PengajuanCutiNotification([
                    'title'   => 'Pengajuan Cuti Baru',
                    'message' => "{$karyawan->first_name} mengajukan {$request->jenis_cuti} selama {$request->jumlah_hari} hari.",
                    'url'     => route('kepegawaian.cuti.index'),
                    'type'    => 'info'
                ]));
            }
        }
        // ==================================================================

        return response()->json(['status' => 'success', 'message' => 'Pengajuan cuti berhasil dikirim!']);
    }

    // 2. UPDATE (Perubahan Cuti)
    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_cuti'      => 'required|string',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jumlah_hari'     => 'required|integer|min:1',
            'alasan'          => 'required|string'
        ]);

        $karyawan = Karyawan::with('unitKerja.penanggungJawab')
            ->where('user_id_login', Auth::id())
            ->firstOrFail();
        
        $cuti = Cuti::where('id', $id)
                    ->where('user_id', $karyawan->user_id)
                    ->where('status', 'Pending')
                    ->firstOrFail();

        $cuti->update($request->only(['jenis_cuti', 'tanggal_mulai', 'tanggal_selesai', 'jumlah_hari', 'alasan']));

        // Kirim Notifikasi Perubahan ke Penanggung Jawab
        $daftarPenanggungJawab = $karyawan->unitKerja->penanggungJawab ?? collect();
        foreach ($daftarPenanggungJawab as $userPJ) {
            if ($userPJ && isset($userPJ->id)) {
                $userPJ->notify(new PengajuanCutiNotification([
                    'title'   => 'Perubahan Pengajuan Cuti',
                    'message' => "{$karyawan->first_name} memperbarui detail pengajuan cutinya.",
                    'url'     => route('kepegawaian.cuti.index'),
                    'type'    => 'warning'
                ]));
            }
        }

        return response()->json(['status' => 'success', 'message' => 'Pengajuan cuti berhasil diperbarui!']);
    }

    // 3. DESTROY (Pembatalan Cuti)
    public function destroy($id)
    {
        $karyawan = Karyawan::with('unitKerja.penanggungJawab')
            ->where('user_id_login', Auth::id())
            ->firstOrFail();
            
        $cuti = Cuti::where('id', $id)
                    ->where('user_id', $karyawan->user_id)
                    ->where('status', 'Pending')
                    ->firstOrFail();
        
        $cuti->delete();

        // Kirim Notifikasi Pembatalan ke Penanggung Jawab
        $daftarPenanggungJawab = $karyawan->unitKerja->penanggungJawab ?? collect();
        foreach ($daftarPenanggungJawab as $userPJ) {
            if ($userPJ && isset($userPJ->id)) {
                $userPJ->notify(new PengajuanCutiNotification([
                    'title'   => 'Pembatalan Pengajuan Cuti',
                    'message' => "{$karyawan->first_name} telah membatalkan pengajuan cutinya.",
                    'url'     => route('kepegawaian.cuti.index'),
                    'type'    => 'danger'
                ]));
            }
        }

        return response()->json(['status' => 'success', 'message' => 'Pengajuan cuti dibatalkan!']);
    }

    // 4. UPDATE STATUS / ACC (Ke User Pengaju)
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Disetujui,Ditolak']);
        
        if (!Auth::user()->hasRole(['super-admin', 'kepegawaian']) && Auth::user()->level !== 'admin') {
            return response()->json(['message' => 'Anda tidak memiliki akses.'], 403);
        }
    
        $cuti = Cuti::with('karyawan')->findOrFail($id);
        
        $cuti->update([
            'status'      => $request->status,
            'approved_by' => Auth::user()->name 
        ]);

        // Kirim Notifikasi Status ke User Pengaju
        $karyawanPengaju = $cuti->karyawan;
        if ($karyawanPengaju && $karyawanPengaju->user_id_login) {
            $userPengaju = User::find($karyawanPengaju->user_id_login);
            if ($userPengaju) {
                $badgeType = $request->status === 'Disetujui' ? 'success' : 'danger';
                $userPengaju->notify(new PengajuanCutiNotification([
                    'title'   => 'Status Pengajuan Cuti',
                    'message' => "Pengajuan cuti Anda telah {$request->status} oleh " . Auth::user()->name,
                    'url'     => route('kepegawaian.cuti.index'),
                    'type'    => $badgeType
                ]));
            }
        }
    
        return response()->json(['status' => 'success', 'message' => 'Status pengajuan berhasil diperbarui!']);
    }
}