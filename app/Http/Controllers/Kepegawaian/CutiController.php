<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\Cuti;
use App\Models\Kepegawaian\Karyawan;
use App\Models\User;
use App\Notifications\PengajuanCutiNotification;
use App\Services\Kepegawaian\CutiIzinService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CutiController extends Controller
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
                $recipient->notify(new PengajuanCutiNotification([
                    'title'   => $title,
                    'message' => $message,
                    'url'     => route('kepegawaian.cuti.index', ['tab' => 'approval']),
                    'type'    => $type,
                ]));
            }
        }
    }

    // Menampilkan halaman utama Cuti
    public function index()
    {
        $user = Auth::user();
        $isKepegawaian = CutiIzinService::hasKepegawaianRole($user);
        $managedUnitIds = CutiIzinService::getManagedUnitIds($user);
        $isUnitPenanggungJawab = !empty($managedUnitIds);
        $isAdmin = $isKepegawaian || $isUnitPenanggungJawab;

        $canRequestCuti = CutiIzinService::canUserRequestCuti($user);
        $cutiTypes = CutiIzinService::getCutiTypes();
        $allowedRoles = config('kepegawaian.cuti.allowed_roles', []);

        $karyawan = Karyawan::where('user_id_login', $user->id)->first();
        $personalSummary = $karyawan
            ? CutiIzinService::getEmployeeSummary($karyawan->user_id)
            : null;

        $kepegawaianContacts = User::whereHas('roles', fn ($q) => $q->whereRaw('LOWER(name) = ?', ['kepegawaian']))
            ->select('id', 'name', 'email', 'phone')
            ->orderBy('name')
            ->get();

        return view('kepegawaian.cuti.index', compact(
            'isAdmin',
            'isKepegawaian',
            'isUnitPenanggungJawab',
            'canRequestCuti',
            'cutiTypes',
            'allowedRoles',
            'personalSummary',
            'kepegawaianContacts'
        ));
    }

    // Endpoint AJAX untuk mengambil data cuti yang sudah di-filter
    public function getData(Request $request)
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id_login', $user->id)->first();
        $isKepegawaian = CutiIzinService::hasKepegawaianRole($user);
        $managedUnitIds = CutiIzinService::getManagedUnitIds($user);
        $canApprove = $isKepegawaian || !empty($managedUnitIds);

        $query = Cuti::with(['karyawan.unitKerja']);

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

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_mulai', [$request->start_date, $request->end_date]);
        }

        $cutis = $query->latest()->get();

        $cutis->map(function ($item) {
            $item->tanggal_format = date('d-m-Y', strtotime($item->tanggal_mulai)) . ' s/d ' . date('d-m-Y', strtotime($item->tanggal_selesai));
            $item->nama_karyawan = $item->karyawan ? trim($item->karyawan->first_name . ' ' . ($item->karyawan->last_name ?? '')) : '-';
            $item->nama_unit = $item->karyawan?->unitKerja?->nama_unit ?? ($item->karyawan?->unit_kerja ?? '-');
            $item->is_annual_quota = CutiIzinService::isAnnualQuotaType((string) $item->jenis_cuti);
            return $item;
        });

        $summary = ($request->view_type === 'mine' && $karyawan)
            ? CutiIzinService::getEmployeeSummary($karyawan->user_id)
            : null;

        return response()->json([
            'data'    => $cutis,
            'summary' => $summary,
        ]);
    }

    // 1. STORE (Pengajuan Baru)
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!CutiIzinService::canUserRequestCuti($user)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Role akun Anda tidak termasuk dalam daftar role yang diperbolehkan mengajukan cuti.'
            ], 403);
        }

        $allowedTypeKeys = array_keys(CutiIzinService::getCutiTypes());

        $request->validate([
            'jenis_cuti'      => ['required', 'string', Rule::in($allowedTypeKeys)],
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jumlah_hari'     => 'required|integer|min:1',
            'alasan'          => 'required|string'
        ]);

        $karyawan = Karyawan::with('unitKerja.penanggungJawab')
            ->where('user_id_login', $user->id)
            ->first();

        if (!$karyawan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data profil karyawan tidak ditemukan untuk akun login Anda. Hubungi admin kepegawaian.'
            ], 404);
        }

        $quotaError = CutiIzinService::validateCutiQuota(
            $karyawan->user_id,
            $request->jenis_cuti,
            $request->tanggal_mulai,
            $request->tanggal_selesai,
            (int) $request->jumlah_hari
        );

        if ($quotaError) {
            return response()->json([
                'status'  => 'error',
                'message' => $quotaError,
            ], 422);
        }

        Cuti::create([
            'cuti_id'         => 'CT-' . date('Ymd') . rand(100, 999),
            'user_id'         => $karyawan->user_id,
            'jenis_cuti'      => $request->jenis_cuti,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jumlah_hari'     => $request->jumlah_hari,
            'alasan'          => $request->alasan,
            'status'          => 'Pending'
        ]);

        $namaPengaju = trim($karyawan->first_name . ' ' . ($karyawan->last_name ?? ''));
        $namaUnit = $karyawan->unitKerja?->nama_unit ?? ($karyawan->unit_kerja ?? 'Unit Kerja');

        // Kirim notifikasi ke Penanggung Jawab Unit Kerja DAN User ber-role Kepegawaian
        $this->notifyApprovers(
            $karyawan,
            'Pengajuan Cuti Baru',
            "{$namaPengaju} ({$namaUnit}) mengajukan {$request->jenis_cuti} selama {$request->jumlah_hari} hari.",
            'info'
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Pengajuan cuti berhasil dikirim!',
            'summary' => CutiIzinService::getEmployeeSummary($karyawan->user_id),
        ]);
    }

    // 2. UPDATE (Perubahan Cuti)
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!CutiIzinService::canUserRequestCuti($user)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Role akun Anda tidak diperbolehkan mengajukan atau mengubah cuti.'
            ], 403);
        }

        $karyawan = Karyawan::with('unitKerja.penanggungJawab')
            ->where('user_id_login', $user->id)
            ->firstOrFail();

        $cuti = Cuti::where('id', $id)
            ->where('user_id', $karyawan->user_id)
            ->where('status', 'Pending')
            ->firstOrFail();

        $allowedTypeKeys = collect(array_keys(CutiIzinService::getCutiTypes()))
            ->push($cuti->jenis_cuti)
            ->unique()
            ->values()
            ->all();

        $request->validate([
            'jenis_cuti'      => ['required', 'string', Rule::in($allowedTypeKeys)],
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jumlah_hari'     => 'required|integer|min:1',
            'alasan'          => 'required|string'
        ]);

        $quotaError = CutiIzinService::validateCutiQuota(
            $karyawan->user_id,
            $request->jenis_cuti,
            $request->tanggal_mulai,
            $request->tanggal_selesai,
            (int) $request->jumlah_hari,
            (int) $cuti->id
        );

        if ($quotaError) {
            return response()->json([
                'status'  => 'error',
                'message' => $quotaError,
            ], 422);
        }

        $cuti->update($request->only(['jenis_cuti', 'tanggal_mulai', 'tanggal_selesai', 'jumlah_hari', 'alasan']));

        $namaPengaju = trim($karyawan->first_name . ' ' . ($karyawan->last_name ?? ''));
        $namaUnit = $karyawan->unitKerja?->nama_unit ?? ($karyawan->unit_kerja ?? 'Unit Kerja');

        // Kirim notifikasi perubahan ke Penanggung Jawab Unit Kerja DAN Kepegawaian
        $this->notifyApprovers(
            $karyawan,
            'Perubahan Pengajuan Cuti',
            "{$namaPengaju} ({$namaUnit}) memperbarui detail pengajuan cutinya.",
            'warning'
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Pengajuan cuti berhasil diperbarui!',
            'summary' => CutiIzinService::getEmployeeSummary($karyawan->user_id),
        ]);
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

        $namaPengaju = trim($karyawan->first_name . ' ' . ($karyawan->last_name ?? ''));
        $namaUnit = $karyawan->unitKerja?->nama_unit ?? ($karyawan->unit_kerja ?? 'Unit Kerja');

        // Kirim notifikasi pembatalan ke Penanggung Jawab Unit Kerja DAN Kepegawaian
        $this->notifyApprovers(
            $karyawan,
            'Pembatalan Pengajuan Cuti',
            "{$namaPengaju} ({$namaUnit}) telah membatalkan pengajuan cutinya.",
            'danger'
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Pengajuan cuti dibatalkan!',
            'summary' => CutiIzinService::getEmployeeSummary($karyawan->user_id),
        ]);
    }

    // 4. UPDATE STATUS / ACC (Penanggung Jawab Unit Kerja atau Role Kepegawaian)
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Disetujui,Ditolak']);

        $user = Auth::user();
        $cuti = Cuti::with('karyawan.unitKerja.penanggungJawab')->findOrFail($id);

        $isKepegawaian = CutiIzinService::hasKepegawaianRole($user);
        $managedUnitIds = CutiIzinService::getManagedUnitIds($user);
        $targetUnitId = $cuti->karyawan?->unit_kerja_id ? (int) $cuti->karyawan->unit_kerja_id : null;
        $isPjOfUnit = $targetUnitId !== null && in_array($targetUnitId, $managedUnitIds, true);

        if (!$isKepegawaian && !$isPjOfUnit) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses. Persetujuan hanya dapat dilakukan oleh Penanggung Jawab Unit Kerja atau Kepegawaian.'
            ], 403);
        }

        $roleTag = ($isKepegawaian && !$isPjOfUnit) ? ' (Kepegawaian)' : '';
        $cuti->update([
            'status'      => $request->status,
            'approved_by' => $user->name . $roleTag,
        ]);

        // Kirim Notifikasi Status ke User Pengaju
        $karyawanPengaju = $cuti->karyawan;
        if ($karyawanPengaju && $karyawanPengaju->user_id_login) {
            $userPengaju = User::find($karyawanPengaju->user_id_login);
            if ($userPengaju) {
                $badgeType = $request->status === 'Disetujui' ? 'success' : 'danger';
                $userPengaju->notify(new PengajuanCutiNotification([
                    'title'   => 'Status Pengajuan Cuti',
                    'message' => "Pengajuan cuti Anda telah {$request->status} oleh {$user->name}{$roleTag}.",
                    'url'     => route('kepegawaian.cuti.index'),
                    'type'    => $badgeType
                ]));
            }
        }

        // Beri tahu Penanggung Jawab Unit / Kepegawaian lain bahwa pengajuan sudah dikonfirmasi
        if ($karyawanPengaju) {
            $namaPengaju = trim($karyawanPengaju->first_name . ' ' . ($karyawanPengaju->last_name ?? ''));
            $namaUnit = $karyawanPengaju->unitKerja?->nama_unit ?? ($karyawanPengaju->unit_kerja ?? 'Unit Kerja');
            $badgeType = $request->status === 'Disetujui' ? 'success' : 'danger';

            $this->notifyApprovers(
                $karyawanPengaju,
                "Cuti {$request->status}",
                "Pengajuan cuti {$namaPengaju} ({$namaUnit}) telah {$request->status} oleh {$user->name}{$roleTag}.",
                $badgeType,
                $user->id
            );
        }

        return response()->json(['status' => 'success', 'message' => 'Status pengajuan berhasil diperbarui!']);
    }
}
