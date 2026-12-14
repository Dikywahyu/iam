<?php

namespace App\Http\Controllers\Rektor\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Rektor\ProgramRealization;
use App\Models\Rektor\ProgramEvidence;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProgramRealizationController extends Controller
{
    use RektorAjaxResponse;

    public function index(Request $request)
    {
        $query = ProgramRealization::with([
            'programUnitTarget.rectorProgram',
            'programUnitTarget.unitKerja',
            'actionPlan.picUser',
            'reporter',
            'verificationStatus',
            'evidences.evidenceType',
        ]);

        if ($request->filled('program_unit_target_id')) {
            $query->where('program_unit_target_id', $this->resolveId($request->program_unit_target_id));
        }

        return $this->successResponse($query->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_unit_target_id' => 'required|exists:program_unit_targets,id',
            'action_plan_id'         => 'nullable|exists:program_action_plans,id',
            'period_month'           => 'required|integer|between:1,12',
            'period_quarter'         => 'required|integer|between:1,4',
            'achieved_value'         => 'required|numeric|min:0',
            'budget_absorbed'        => 'nullable|numeric|min:0',
            'achievement_notes'      => 'required|string',
            'obstacles'              => 'nullable|string',
            'follow_up_plan'         => 'nullable|string',
            // Validasi lampiran bukti (bisa multiple)
            'evidences'                             => 'nullable|array',
            'evidences.*.evidence_type_id'          => 'required_with:evidences|exists:master_references,id',
            'evidences.*.document_title'            => 'required_with:evidences|string|max:255',
            'evidences.*.file'                      => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:10240',
            'evidences.*.external_url'              => 'nullable|url',
            'evidences.*.accreditation_standard_tag'=> 'nullable|string|max:100',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $realization = ProgramRealization::create([
                'program_unit_target_id' => $validated['program_unit_target_id'],
                'action_plan_id'         => $validated['action_plan_id'] ?? null,
                'reported_by'            => Auth::id(),
                'period_month'           => $validated['period_month'],
                'period_quarter'         => $validated['period_quarter'],
                'achieved_value'         => $validated['achieved_value'],
                'budget_absorbed'        => $validated['budget_absorbed'] ?? 0,
                'achievement_notes'      => $validated['achievement_notes'],
                'obstacles'              => $validated['obstacles'] ?? null,
                'follow_up_plan'         => $validated['follow_up_plan'] ?? null,
            ]);

            if (!empty($validated['evidences'])) {
                foreach ($validated['evidences'] as $index => $ev) {
                    $filePath = null;
                    if ($request->hasFile("evidences.{$index}.file")) {
                        $filePath = $request->file("evidences.{$index}.file")
                            ->store('rektor/evidences/' . date('Y/m'), 'public');
                    }

                    ProgramEvidence::create([
                        'program_realization_id'     => $realization->id,
                        'evidence_type_id'           => $ev['evidence_type_id'],
                        'document_title'             => $ev['document_title'],
                        'file_path'                  => $filePath,
                        'external_url'               => $ev['external_url'] ?? null,
                        'accreditation_standard_tag' => $ev['accreditation_standard_tag'] ?? null,
                        'uploaded_by'                => Auth::id(),
                    ]);
                }
            }

            return $this->successResponse($realization->load('evidences'), 'Laporan realisasi & bukti berhasil disimpan', 201);
        });
    }
    
    // Tambahkan method update() di dalam ProgramRealizationController:
    public function update(Request $request, $id)
    {
        $realization = ProgramRealization::findOrFail($this->resolveId($id));
    
        $validated = $request->validate([
            'period_month'                            => 'required|integer|between:1,12',
            'period_quarter'                          => 'required|integer|between:1,4',
            'achieved_value'                          => 'required|numeric|min:0',
            'budget_absorbed'                         => 'nullable|numeric|min:0',
            'achievement_notes'                       => 'required|string',
            'obstacles'                               => 'nullable|string',
            'follow_up_plan'                          => 'nullable|string',
            'evidences'                               => 'nullable|array',
            'evidences.*.evidence_type_id'            => 'required_with:evidences|exists:master_references,id',
            'evidences.*.document_title'              => 'required_with:evidences|string|max:255',
            'evidences.*.file'                        => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:10240',
            'evidences.*.external_url'                => 'nullable|url',
            'evidences.*.accreditation_standard_tag'  => 'nullable|string|max:100',
        ]);
    
        return DB::transaction(function () use ($realization, $validated, $request) {
            $realization->update([
                'period_month'      => $validated['period_month'],
                'period_quarter'    => $validated['period_quarter'],
                'achieved_value'    => $validated['achieved_value'],
                'budget_absorbed'   => $validated['budget_absorbed'] ?? 0,
                'achievement_notes' => $validated['achievement_notes'],
                'obstacles'         => $validated['obstacles'] ?? null,
                'follow_up_plan'    => $validated['follow_up_plan'] ?? null,
            ]);
    
            if (!empty($validated['evidences'])) {
                foreach ($validated['evidences'] as $index => $ev) {
                    $filePath = null;
                    if ($request->hasFile("evidences.{$index}.file")) {
                        $filePath = $request->file("evidences.{$index}.file")
                            ->store('rektor/evidences/' . date('Y/m'), 'public');
                    }
    
                    ProgramEvidence::create([
                        'program_realization_id'     => $realization->id,
                        'evidence_type_id'           => $ev['evidence_type_id'],
                        'document_title'             => $ev['document_title'],
                        'file_path'                  => $filePath,
                        'external_url'               => $ev['external_url'] ?? null,
                        'accreditation_standard_tag' => $ev['accreditation_standard_tag'] ?? null,
                        'uploaded_by'                => Auth::id(),
                    ]);
                }
            }
    
            return $this->successResponse($realization->load('evidences'), 'Laporan realisasi berhasil diperbarui');
        });
    }
    
    // Perbarui method verify() agar memvalidasi role LPM / Permission:
    public function verify(Request $request, $id)
    {
        $user = Auth::user();
        $userRoles = $user->getRoleNames()->map(fn($r) => strtolower($r))->toArray();
        $canVerify = in_array('lpm', $userRoles)
            || in_array('super admin', $userRoles)
            || $user->checkPermissionTo('rektor-realisasi-verify');
    
        if (!$canVerify) {
            return $this->errorResponse('Akses ditolak. Hanya tim LPM yang berwenang memverifikasi realisasi.', 403);
        }
    
        $realization = ProgramRealization::findOrFail($this->resolveId($id));
    
        $validated = $request->validate([
            'verification_status_id' => 'nullable|exists:master_references,id',
        ]);
    
        $statusId = $validated['verification_status_id'] ?: null;
    
        $realization->update([
            'verification_status_id' => $statusId,
            'verified_by'            => $statusId ? Auth::id() : null,
            'verified_at'            => $statusId ? now() : null,
        ]);
    
        return $this->successResponse($realization->load('verificationStatus'), 'Status verifikasi realisasi berhasil diperbarui');
    }

     

    public function destroyEvidence($id)
    {
        $evidence = ProgramEvidence::findOrFail($this->resolveId($id));
        if ($evidence->file_path && Storage::disk('public')->exists($evidence->file_path)) {
            Storage::disk('public')->delete($evidence->file_path);
        }
        $evidence->delete();

        return $this->successResponse(null, 'Dokumen bukti berhasil dihapus');
    }

    public function destroy($id)
    {
        $realization = ProgramRealization::findOrFail($this->resolveId($id));
        $realization->delete();
        return $this->successResponse(null, 'Laporan realisasi berhasil dihapus');
    }
}