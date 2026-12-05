<?php

namespace App\Http\Controllers\Rektor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Rektor\SystemActivityLog;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ImpersonateController extends Controller
{
    use RektorAjaxResponse;

    public function impersonate(Request $request, $userId)
    {
        $currentUser = Auth::user();

        // Pastikan hanya Super Admin atau Rektor (atau yang sedang aktif dalam sesi impersonate) yang diizinkan
        $originalUserId = Session::get('impersonator_id', $currentUser->id);
        $originalUser = User::findOrFail($originalUserId);

        if (!$originalUser->hasAnyRole(['Super Admin', 'Rektor'])) {
            return $this->errorResponse('Anda tidak memiliki hak akses untuk bertindak sebagai pengguna lain.', 403);
        }

        $targetUser = User::findOrFail($this->resolveId($userId));

        if ($targetUser->id === $originalUser->id) {
            return $this->leave($request);
        }

        // Simpan ID asli Super Admin / Rektor di session jika belum ada
        if (!Session::has('impersonator_id')) {
            Session::put('impersonator_id', $originalUser->id);
            Session::put('impersonator_name', $originalUser->name);
        }

        // Catat aktivitas ke Audit Log demi transparansi SPMI
        SystemActivityLog::create([
            'user_id'        => $originalUser->id,
            'auditable_type' => User::class,
            'auditable_id'   => $targetUser->id,
            'event'          => 'impersonate_started',
            'new_values'     => [
                'impersonator' => $originalUser->name,
                'target_user'  => $targetUser->name,
            ],
            'ip_address'     => $request->ip(),
        ]);

        // Login sebagai user tujuan
        Auth::login($targetUser);

        return $this->successResponse([
            'redirect_url' => route('rektor.view.kanban'),
        ], "Sekarang Anda bertindak sebagai {$targetUser->name}");
    }

    public function leave(Request $request)
    {
        if (!Session::has('impersonator_id')) {
            return $this->errorResponse('Tidak ada sesi penyamaran yang aktif.', 400);
        }

        $originalUserId = Session::pull('impersonator_id');
        Session::forget('impersonator_name');

        $impersonatedUser = Auth::user();
        $originalUser = User::findOrFail($originalUserId);

        // Catat pengakhiran sesi ke Audit Log
        SystemActivityLog::create([
            'user_id'        => $originalUser->id,
            'auditable_type' => User::class,
            'auditable_id'   => $impersonatedUser->id,
            'event'          => 'impersonate_ended',
            'ip_address'     => $request->ip(),
        ]);

        Auth::login($originalUser);

        return $this->successResponse([
            'redirect_url' => route('rektor.dashboard'),
        ], "Kembali ke akun asli: {$originalUser->name}");
    }
}