<?php

namespace App\Http\Controllers\Rektor\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Rektor\AmiaAuditPeriod;
use App\Models\Rektor\AmiaAuditorAssignment;
use App\Models\Rektor\AmiaFinding;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AmiaAuditController extends Controller
{
    use RektorAjaxResponse;

    // --- 1. PERIODE AUDIT & RTM ---
    public function indexPeriods()
    {
        $data = AmiaAuditPeriod::with('renstraPeriod')
            ->withCount(['auditorAssignments', 'findings'])
            ->latest('audit_start_date')
            ->get();

        return $this->successResponse($data);
    }

    public function storePeriod(Request $request)
    {
        $validated = $request->validate([
            'renstra_period_id'   => 'required|exists:renstra_periods,id',
            'code'                => 'required|string|max:50|unique:amia_audit_periods,code',
            'name'                => 'required|string|max:200',
            'audit_start_date'    => 'required|date',
            'audit_end_date'      => 'required|date|after_or_equal:audit_start_date',
            'rtm_date'            => 'nullable|date',
            'rtm_minutes_summary' => 'nullable|string',
            'is_active'           => 'boolean',
        ]);

        $period = AmiaAuditPeriod::create($validated);
        return $this->successResponse($period, 'Periode audit AMIA berhasil dibuat', 201);
    }

    public function updatePeriod(Request $request, $id)
    {
        $period = AmiaAuditPeriod::findOrFail($this->resolveId($id));

        $validated = $request->validate([
            'code'                => 'required|string|max:50|unique:amia_audit_periods,code,' . $period->id,
            'name'                => 'required|string|max:200',
            'audit_start_date'    => 'required|date',
            'audit_end_date'      => 'required|date|after_or_equal:audit_start_date',
            'rtm_date'            => 'nullable|date',
            'rtm_minutes_summary' => 'nullable|string',
            'is_active'           => 'boolean',
        ]);

        $period->update($validated);
        return $this->successResponse($period, 'Periode audit AMIA berhasil diperbarui');
    }

    public function destroyPeriod($id)
    {
        AmiaAuditPeriod::findOrFail($this->resolveId($id))->delete();
        return $this->successResponse(null, 'Periode audit dihapus');
    }

    // --- 2. PENUGASAN AUDITOR VS AUDITEE ---
    public function indexAssignments(Request $request)
    {
        $query = AmiaAuditorAssignment::with(['auditPeriod', 'unitKerja', 'auditor']);

        if ($request->filled('amia_audit_period_id')) {
            $query->where('amia_audit_period_id', $request->amia_audit_period_id);
        }

        return $this->successResponse($query->latest()->get());
    }

    public function storeAssignment(Request $request)
    {
        $validated = $request->validate([
            'amia_audit_period_id' => 'required|exists:amia_audit_periods,id',
            'unit_kerja_id'        => 'required|exists:unit_kerjas,id',
            'auditor_user_id'      => 'required|exists:users,id',
            'auditor_role'         => 'required|string|max:100',
            'sk_assignment_number' => 'nullable|string|max:100',
            'visit_date'           => 'nullable|date',
        ]);

        $assignment = AmiaAuditorAssignment::updateOrCreate(
            [
                'amia_audit_period_id' => $validated['amia_audit_period_id'],
                'unit_kerja_id'        => $validated['unit_kerja_id'],
                'auditor_user_id'      => $validated['auditor_user_id'],
            ],
            $validated
        );

        return $this->successResponse($assignment, 'Penugasan auditor berhasil disimpan', 201);
    }

    public function destroyAssignment($id)
    {
        AmiaAuditorAssignment::findOrFail($this->resolveId($id))->delete();
        return $this->successResponse(null, 'Penugasan auditor dihapus');
    }

    // --- 3. TEMUAN AUDIT (PLOR) & PTK ---
    public function indexFindings(Request $request)
    {
        $query = AmiaFinding::with([
            'auditPeriod',
            'unitKerja',
            'strategicPillar',
            'programUnitTarget.rectorProgram',
            'auditor',
            'findingCategory',
            'ptkStatus',
        ]);

        if ($request->filled('amia_audit_period_id')) {
            $query->where('amia_audit_period_id', $request->amia_audit_period_id);
        }
        if ($request->filled('unit_kerja_id')) {
            $query->where('unit_kerja_id', $request->unit_kerja_id);
        }

        return $this->successResponse($query->latest()->get());
    }

    public function storeFinding(Request $request)
    {
        $validated = $request->validate([
            'amia_audit_period_id'   => 'required|exists:amia_audit_periods,id',
            'unit_kerja_id'          => 'required|exists:unit_kerjas,id',
            'strategic_pillar_id'    => 'nullable|exists:strategic_pillars,id',
            'program_unit_target_id' => 'nullable|exists:program_unit_targets,id',
            'finding_category_id'    => 'required|exists:master_references,id',
            'finding_description'    => 'required|string',
            'correction_deadline'    => 'nullable|date',
            'ptk_status_id'          => 'nullable|exists:master_references,id',
        ]);

        $finding = AmiaFinding::create([
            ...$validated,
            'auditor_user_id' => Auth::id(),
        ]);

        return $this->successResponse($finding, 'Temuan audit berhasil dicatat', 201);
    }

    // Diisi oleh Auditee (Dekan/Kaprodi/Biro): Analisis Akar Masalah & Rencana Koreksi (PTK)
    public function respondPtk(Request $request, $id)
    {
        $finding = AmiaFinding::findOrFail($this->resolveId($id));

        $validated = $request->validate([
            'root_cause_analysis'    => 'required|string',
            'corrective_action_plan' => 'required|string',
            'preventive_action_plan' => 'nullable|string',
            'ptk_status_id'          => 'nullable|exists:master_references,id',
        ]);

        $finding->update($validated);
        return $this->successResponse($finding, 'Tanggapan PTK & akar masalah berhasil dikirim');
    }

    // Diverifikasi dan ditutup oleh Auditor
    public function closeFinding(Request $request, $id)
    {
        $finding = AmiaFinding::findOrFail($this->resolveId($id));

        $validated = $request->validate([
            'ptk_status_id'         => 'required|exists:master_references,id',
            'auditor_closing_notes' => 'required|string',
        ]);

        $finding->update([
            'ptk_status_id'         => $validated['ptk_status_id'],
            'auditor_closing_notes' => $validated['auditor_closing_notes'],
            'closed_at'             => now(),
        ]);

        return $this->successResponse($finding, 'Verifikasi penutupan temuan audit berhasil disimpan');
    }

    public function destroyFinding($id)
    {
        AmiaFinding::findOrFail($this->resolveId($id))->delete();
        return $this->successResponse(null, 'Temuan audit dihapus');
    }
}