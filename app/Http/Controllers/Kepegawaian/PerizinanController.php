<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\Perizinan;
use App\Models\Kepegawaian\Karyawan;
use App\Models\User;
use App\Notifications\PengajuanIzinNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PerizinanController extends Controller
{
    // Menampilkan halaman utama Perizinan
    public function index()
    {
        $user = Auth::user();
    
        // 1. Cek apakah user adalah admin sistem atau kepegawaian
        $isSystemAdmin = $user->hasRole(['Super Admin', 'Kepegawaian']) || $user->level === 'admin';
    
        // 2. Cek apakah user yang login terdaftar sebagai penanggung jawab unit kerja
        $isUnitPenanggungJawab = DB::table('unit_kerja_penanggung_jawab')
            ->where('user_id', $user->id)
            ->exists();
    
        $isAdmin = $isSystemAdmin || $isUnitPenanggungJawab;
    
        return view('kepegawaian.perizinan.index', compact('isAdmin'));
    }

    // Endpoint AJAX untuk mengambil data perizinan
    public function getData(Request $request)
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id_login', $user->id)->first();
        $isSystemAdmin = $user->hasRole(['super-admin', 'kepegawaian']) || $user->level === 'admin';
        $isUnitPenanggungJawab = DB::table('unit_kerja_penanggung_jawab')->where('user_id', $user->id)->exists();
        $isAdmin = $isSystemAdmin || $isUnitPenanggungJawab;
        
        $query = Perizinan::with('karyawan');

        // Filter tampilan data berdasarkan tab
        if ($request->view_type === 'mine' || !$isAdmin) {
            $query->where('user_id', $karyawan->user_id ?? '');
        }

        // Filter rentang tanggal izin
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_izin', [$request->start_date, $request->end_date]);
        }

        $perizinans = $query->latest()->get();

        $perizinans->map(function($item) {
            $item->tanggal_format = date('d-m-Y', strtotime($item->tanggal_izin));
            $item->jam_format = ($item->jam_mulai && $item->jam_selesai) ? "{$item->jam_mulai} - {$item->jam_selesai}" : '-';
            $item->nama_karyawan = $item->karyawan ? $item->karyawan->first_name . ' ' . ($item->karyawan->last_name ?? '') : '-';
            return $item;
        });

        return response()->json(['data' => $perizinans]);
    }
    
    // 1. STORE (Pengajuan Baru)
    public function store(Request $request)
    {
        $request->validate([
            'jenis_izin'     => 'required|string',
            'tanggal_izin'   => 'required|date',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required|after:jam_mulai',
            'alasan'         => 'required|string',
            'bukti_lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $karyawan = Karyawan::with('unitKerja.penanggungJawab')
            ->where('user_id_login', Auth::id())
            ->first();
        
        // Jika ternyata ID login disimpan di kolom user_id atau id_user, Anda bisa gunakan fallback:
        // ->where(function ($q) {
        //     $q->where('user_id_login', Auth::id())
        //       ->orWhere('id_user', Auth::id());
        // })
        
        if (!$karyawan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data profil karyawan tidak ditemukan untuk akun login Anda. Hubungi admin kepegawaian.'.Auth::id()
            ], 404);
        }

        $pathLampiran = null;
        if ($request->hasFile('bukti_lampiran')) {
            $pathLampiran = $request->file('bukti_lampiran')->store('lampiran_izin', 'public');
        }

        $perizinan = Perizinan::create([
            'perizinan_id'   => 'IZ-' . date('Ymd') . rand(100, 999), 
            'user_id'        => $karyawan->user_id,
            'jenis_izin'     => $request->jenis_izin,
            'tanggal_izin'   => $request->tanggal_izin,
            'jam_mulai'      => $request->jam_mulai,
            'jam_selesai'    => $request->jam_selesai,
            'alasan'         => $request->alasan,
            'bukti_lampiran' => $pathLampiran,
            'status'         => 'Pending'
        ]);

        // ================= NOTIFIKASI KE PENANGGUNG JAWAB =================
        $daftarPenanggungJawab = $karyawan->unitKerja->penanggungJawab ?? collect();

        foreach ($daftarPenanggungJawab as $userPJ) {
            if ($userPJ && isset($userPJ->id)) {
                $userPJ->notify(new PengajuanIzinNotification([
                    'title'   => 'Pengajuan Izin Baru',
                    'message' => "{$karyawan->first_name} mengajukan {$request->jenis_izin} pada tanggal {$request->tanggal_izin}.",
                    'url'     => route('kepegawaian.perizinan.index'),
                    'type'    => 'info'
                ]));
            }
        }
        // ==================================================================

        return response()->json(['status' => 'success', 'message' => 'Pengajuan izin berhasil dikirim!']);
    }

    // 2. UPDATE (Perubahan Izin)
    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_izin'     => 'required|string',
            'tanggal_izin'   => 'required|date',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required|after:jam_mulai',
            'alasan'         => 'required|string',
            'bukti_lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $karyawan = Karyawan::with('unitKerja.penanggungJawab')
            ->where('user_id_login', Auth::id())
            ->firstOrFail();
        
        $perizinan = Perizinan::where('id', $id)
                    ->where('user_id', $karyawan->user_id)
                    ->where('status', 'Pending')
                    ->firstOrFail();

        $dataUpdate = [
            'jenis_izin'   => $request->jenis_izin,
            'tanggal_izin' => $request->tanggal_izin,
            'jam_mulai'    => $request->jam_mulai,
            'jam_selesai'  => $request->jam_selesai,
            'alasan'       => $request->alasan,
        ];

        if ($request->hasFile('bukti_lampiran')) {
            $dataUpdate['bukti_lampiran'] = $request->file('bukti_lampiran')->store('lampiran_izin', 'public');
        }

        $perizinan->update($dataUpdate);

        // Kirim Notifikasi Perubahan ke Penanggung Jawab
        $daftarPenanggungJawab = $karyawan->unitKerja->penanggungJawab ?? collect();
        foreach ($daftarPenanggungJawab as $userPJ) {
            if ($userPJ && isset($userPJ->id)) {
                $userPJ->notify(new PengajuanIzinNotification([
                    'title'   => 'Perubahan Pengajuan Izin',
                    'message' => "{$karyawan->first_name} memperbarui detail pengajuan izinnya.",
                    'url'     => route('kepegawaian.perizinan.index'),
                    'type'    => 'warning'
                ]));
            }
        }

        return response()->json(['status' => 'success', 'message' => 'Pengajuan izin berhasil diperbarui!']);
    }

    // 3. DESTROY (Pembatalan Izin)
    public function destroy($id)
    {
        $karyawan = Karyawan::with('unitKerja.penanggungJawab')
            ->where('user_id_login', Auth::id())
            ->firstOrFail();
            
        $perizinan = Perizinan::where('id', $id)
                    ->where('user_id', $karyawan->user_id)
                    ->where('status', 'Pending')
                    ->firstOrFail();
        
        $perizinan->delete();

        // Kirim Notifikasi Pembatalan ke Penanggung Jawab
        $daftarPenanggungJawab = $karyawan->unitKerja->penanggungJawab ?? collect();
        foreach ($daftarPenanggungJawab as $userPJ) {
            if ($userPJ && isset($userPJ->id)) {
                $userPJ->notify(new PengajuanIzinNotification([
                    'title'   => 'Pembatalan Pengajuan Izin',
                    'message' => "{$karyawan->first_name} telah membatalkan pengajuan izinnya.",
                    'url'     => route('kepegawaian.perizinan.index'),
                    'type'    => 'danger'
                ]));
            }
        }

        return response()->json(['status' => 'success', 'message' => 'Pengajuan izin dibatalkan!']);
    }

    // 4. UPDATE STATUS / ACC (Ke User Pengaju)
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Disetujui,Ditolak']);
        
        $user = Auth::user();
        $isSystemAdmin = $user->hasRole(['super-admin', 'kepegawaian']) || $user->level === 'admin';
        $isUnitPenanggungJawab = DB::table('unit_kerja_penanggung_jawab')->where('user_id', $user->id)->exists();

        if (!$isSystemAdmin && !$isUnitPenanggungJawab) {
            return response()->json(['message' => 'Anda tidak memiliki akses.'], 403);
        }
    
        $perizinan = Perizinan::with('karyawan')->findOrFail($id);
        
        $perizinan->update([
            'status'      => $request->status,
            'approved_by' => $user->name 
        ]);

        // Kirim Notifikasi Status ke User Pengaju
        $karyawanPengaju = $perizinan->karyawan;
        if ($karyawanPengaju && $karyawanPengaju->user_id_login) {
            $userPengaju = User::find($karyawanPengaju->user_id_login);
            if ($userPengaju) {
                $badgeType = $request->status === 'Disetujui' ? 'success' : 'danger';
                $userPengaju->notify(new PengajuanIzinNotification([
                    'title'   => 'Status Pengajuan Izin',
                    'message' => "Pengajuan izin Anda telah {$request->status} oleh " . $user->name,
                    'url'     => route('kepegawaian.perizinan.index'),
                    'type'    => $badgeType
                ]));
            }
        }
    
        return response()->json(['status' => 'success', 'message' => 'Status pengajuan berhasil diperbarui!']);
    }
}