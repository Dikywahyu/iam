<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\Perizinan;
use App\Models\Kepegawaian\Karyawan;
use App\Models\User;
use App\Notifications\PengajuanIzinNotification;
use App\Services\Kepegawaian\CutiIzinService;
use Illuminate\Support\Facades\Auth;

class PerizinanController extends Controller
{
    private function notifyApprovers(Karyawan $karyawan, string $title, string $message, string $type = 'info', ?int $excludeUserId = null): void
    {
        $unitPjs = $karyawan->unitKerja?->penanggungJawab ?? collect();
        $kepegawaianUsers = User::whereHas('roles', fn ($q) => $q->whereRaw('LOWER(name) = ?', ['kepegawaian']))->get();

        $recipients = $unitPjs->merge($kepegawaianUsers)->unique('id');
        if ($excludeUserId !== null) {
            $recipients = $recipients->where('id', '!=', $excludeUserId);
        }

        foreach ($recipients as $recipient) {
            if ($recipient && isset($recipient->id)) {
                $recipient->notify(new PengajuanIzinNotification([
                    'title'   => $title,
                    'message' => $message,
                    'url'     => route('kepegawaian.perizinan.index', ['tab' => 'approval']),
                    'type'    => $type,
                ]));
            }
        }
    }

    // Menampilkan halaman utama Perizinan
    public function index()
    {
        $user = Auth::user();
        $isKepegawaian = CutiIzinService::hasKepegawaianRole($user);
        $managedUnitIds = CutiIzinService::getManagedUnitIds($user);
        $isUnitPenanggungJawab = !empty($managedUnitIds);
        $isAdmin = $isKepegawaian || $isUnitPenanggungJawab;

        $kepegawaianContacts = User::whereHas('roles', fn ($q) => $q->whereRaw('LOWER(name) = ?', ['kepegawaian']))
            ->select('id', 'name', 'email', 'phone')
            ->orderBy('name')
            ->get();

        return view('kepegawaian.perizinan.index', compact(
            'isAdmin',
            'isKepegawaian',
            'isUnitPenanggungJawab',
            'kepegawaianContacts'
        ));
    }

    // Endpoint AJAX untuk mengambil data perizinan
    public function getData(Request $request)
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id_login', $user->id)->first();
        $isKepegawaian = CutiIzinService::hasKepegawaianRole($user);
        $managedUnitIds = CutiIzinService::getManagedUnitIds($user);
        $canApprove = $isKepegawaian || !empty($managedUnitIds);

        $query = Perizinan::with(['karyawan.unitKerja']);

        if ($request->view_type === 'approval') {
            if (!$canApprove) {
                return response()->json(['data' => []]);
            }

            if (!$isKepegawaian) {
                $query->whereHas('karyawan', fn ($q) => $q->whereIn('unit_kerja_id', $managedUnitIds));
            }
        } elseif ($request->view_type === 'mine' || !$canApprove) {
            $query->where('user_id', $karyawan->user_id ?? '__NO_KARYAWAN__');
        } elseif (!$isKepegawaian) {
            $query->whereHas('karyawan', fn ($q) => $q->whereIn('unit_kerja_id', $managedUnitIds));
        }

        // Filter rentang tanggal izin
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_izin', [$request->start_date, $request->end_date]);
        }

        $perizinans = $query->latest()->get();

        $perizinans->map(function ($item) {
            $item->tanggal_format = date('d-m-Y', strtotime($item->tanggal_izin));
            $item->jam_format = ($item->jam_mulai && $item->jam_selesai) ? "{$item->jam_mulai} - {$item->jam_selesai}" : '-';
            $item->nama_karyawan = $item->karyawan ? trim($item->karyawan->first_name . ' ' . ($item->karyawan->last_name ?? '')) : '-';
            $item->nama_unit = $item->karyawan?->unitKerja?->nama_unit ?? ($item->karyawan?->unit_kerja ?? '-');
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

        if (!$karyawan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data profil karyawan tidak ditemukan untuk akun login Anda. Hubungi admin kepegawaian.'
            ], 404);
        }

        $pathLampiran = null;
        if ($request->hasFile('bukti_lampiran')) {
            $pathLampiran = $request->file('bukti_lampiran')->store('lampiran_izin', 'public');
        }

        Perizinan::create([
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

        $namaPengaju = trim($karyawan->first_name . ' ' . ($karyawan->last_name ?? ''));
        $namaUnit = $karyawan->unitKerja?->nama_unit ?? ($karyawan->unit_kerja ?? 'Unit Kerja');

        // Kirim notifikasi ke Penanggung Jawab Unit Kerja DAN User ber-role Kepegawaian
        $this->notifyApprovers(
            $karyawan,
            'Pengajuan Izin Baru',
            "{$namaPengaju} ({$namaUnit}) mengajukan {$request->jenis_izin} pada tanggal {$request->tanggal_izin}.",
            'info'
        );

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

        $namaPengaju = trim($karyawan->first_name . ' ' . ($karyawan->last_name ?? ''));
        $namaUnit = $karyawan->unitKerja?->nama_unit ?? ($karyawan->unit_kerja ?? 'Unit Kerja');

        // Kirim notifikasi perubahan ke Penanggung Jawab Unit Kerja DAN Kepegawaian
        $this->notifyApprovers(
            $karyawan,
            'Perubahan Pengajuan Izin',
            "{$namaPengaju} ({$namaUnit}) memperbarui detail pengajuan izinnya.",
            'warning'
        );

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

        $namaPengaju = trim($karyawan->first_name . ' ' . ($karyawan->last_name ?? ''));
        $namaUnit = $karyawan->unitKerja?->nama_unit ?? ($karyawan->unit_kerja ?? 'Unit Kerja');

        // Kirim notifikasi pembatalan ke Penanggung Jawab Unit Kerja DAN Kepegawaian
        $this->notifyApprovers(
            $karyawan,
            'Pembatalan Pengajuan Izin',
            "{$namaPengaju} ({$namaUnit}) telah membatalkan pengajuan izinnya.",
            'danger'
        );

        return response()->json(['status' => 'success', 'message' => 'Pengajuan izin dibatalkan!']);
    }

    // 4. UPDATE STATUS / ACC (Penanggung Jawab Unit Kerja atau Role Kepegawaian)
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Disetujui,Ditolak']);

        $user = Auth::user();
        $perizinan = Perizinan::with('karyawan.unitKerja.penanggungJawab')->findOrFail($id);

        $isKepegawaian = CutiIzinService::hasKepegawaianRole($user);
        $managedUnitIds = CutiIzinService::getManagedUnitIds($user);
        $targetUnitId = $perizinan->karyawan?->unit_kerja_id ? (int) $perizinan->karyawan->unit_kerja_id : null;
        $isPjOfUnit = $targetUnitId !== null && in_array($targetUnitId, $managedUnitIds, true);

        if (!$isKepegawaian && !$isPjOfUnit) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses. Persetujuan hanya dapat dilakukan oleh Penanggung Jawab Unit Kerja atau Kepegawaian.'
            ], 403);
        }

        $roleTag = ($isKepegawaian && !$isPjOfUnit) ? ' (Kepegawaian)' : '';
        $perizinan->update([
            'status'      => $request->status,
            'approved_by' => $user->name . $roleTag,
        ]);

        // Kirim Notifikasi Status ke User Pengaju
        $karyawanPengaju = $perizinan->karyawan;
        if ($karyawanPengaju && $karyawanPengaju->user_id_login) {
            $userPengaju = User::find($karyawanPengaju->user_id_login);
            if ($userPengaju) {
                $badgeType = $request->status === 'Disetujui' ? 'success' : 'danger';
                $userPengaju->notify(new PengajuanIzinNotification([
                    'title'   => 'Status Pengajuan Izin',
                    'message' => "Pengajuan izin Anda telah {$request->status} oleh {$user->name}{$roleTag}.",
                    'url'     => route('kepegawaian.perizinan.index'),
                    'type'    => $badgeType
                ]));
            }
        }

        // Beri tahu Penanggung Jawab Unit / Kepegawaian lain bahwa izin sudah dikonfirmasi
        if ($karyawanPengaju) {
            $namaPengaju = trim($karyawanPengaju->first_name . ' ' . ($karyawanPengaju->last_name ?? ''));
            $namaUnit = $karyawanPengaju->unitKerja?->nama_unit ?? ($karyawanPengaju->unit_kerja ?? 'Unit Kerja');
            $badgeType = $request->status === 'Disetujui' ? 'success' : 'danger';

            $this->notifyApprovers(
                $karyawanPengaju,
                "Izin {$request->status}",
                "Pengajuan izin {$namaPengaju} ({$namaUnit}) telah {$request->status} oleh {$user->name}{$roleTag}.",
                $badgeType,
                $user->id
            );
        }

        return response()->json(['status' => 'success', 'message' => 'Status pengajuan berhasil diperbarui!']);
    }
}
