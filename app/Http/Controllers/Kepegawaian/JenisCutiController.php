<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use App\Models\Kepegawaian\JenisCuti;
use App\Services\Kepegawaian\CutiIzinService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class JenisCutiController extends Controller
{
    private function authorizeAccess(): bool
    {
        return CutiIzinService::canManageJenisCuti(Auth::user());
    }

    public function index()
    {
        if (!$this->authorizeAccess()) {
            abort(403, 'Akses ditolak. Menu ini khusus untuk Super Admin dan Kepegawaian.');
        }

        CutiIzinService::ensureDefaultJenisCutiSeeded();

        return view('kepegawaian.jenis_cuti.index');
    }

    public function getData()
    {
        if (!$this->authorizeAccess()) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        CutiIzinService::ensureDefaultJenisCutiSeeded();
        $items = JenisCuti::orderBy('sort_order')->orderBy('id')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $items,
        ]);
    }

    public function storeOrUpdate(Request $request)
    {
        if (!$this->authorizeAccess()) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'id'                         => 'nullable|exists:jenis_cutis,id',
            'nama'                       => [
                'required',
                'string',
                'max:150',
                Rule::unique('jenis_cutis', 'nama')->ignore($request->id),
            ],
            'counts_toward_annual_quota' => 'nullable|boolean',
            'max_per_year'               => 'nullable|integer|min:1|max:365',
            'max_per_month'              => 'nullable|integer|min:1|max:31',
            'max_days_per_request'       => 'nullable|integer|min:1|max:365',
            'keterangan'                 => 'nullable|string',
            'sort_order'                 => 'nullable|integer|min:0',
            'is_active'                  => 'nullable|boolean',
        ]);

        $record = JenisCuti::updateOrCreate(
            ['id' => $request->id],
            [
                'nama'                       => trim($validated['nama']),
                'counts_toward_annual_quota' => $request->boolean('counts_toward_annual_quota'),
                'max_per_year'               => $validated['max_per_year'] ?? null,
                'max_per_month'              => $validated['max_per_month'] ?? null,
                'max_days_per_request'       => $validated['max_days_per_request'] ?? null,
                'keterangan'                 => $validated['keterangan'] ?? null,
                'sort_order'                 => $validated['sort_order'] ?? 0,
                'is_active'                  => $request->has('is_active') ? $request->boolean('is_active') : true,
            ]
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Pengaturan jenis cuti berhasil disimpan!',
            'data'    => $record,
        ]);
    }

    public function toggleActive($id)
    {
        if (!$this->authorizeAccess()) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $record = JenisCuti::findOrFail($id);
        $record->update(['is_active' => !$record->is_active]);

        return response()->json([
            'status'  => 'success',
            'message' => "Jenis cuti {$record->nama} kini " . ($record->is_active ? 'Aktif' : 'Nonaktif') . '.',
            'data'    => $record,
        ]);
    }

    public function destroy($id)
    {
        if (!$this->authorizeAccess()) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $record = JenisCuti::findOrFail($id);
        $record->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Jenis cuti berhasil dihapus!',
        ]);
    }
}
