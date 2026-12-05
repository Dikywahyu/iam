<?php

namespace App\Http\Controllers\Rektor\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Rektor\ObeProgramOutcome;
use App\Models\Rektor\ObeOutcomeAssessment;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ObeOutcomeController extends Controller
{
    use RektorAjaxResponse;

    // --- 1. MASTER CPL PRODI ---
    public function indexOutcomes(Request $request)
    {
        $query = ObeProgramOutcome::with(['unitKerja', 'strategicPillar', 'domainCategory'])
            ->withAvg('assessments', 'achieved_score');

        if ($request->filled('unit_kerja_id')) {
            $query->where('unit_kerja_id', $request->unit_kerja_id);
        }

        return $this->successResponse($query->orderBy('code')->get());
    }

    public function storeOutcome(Request $request)
    {
        $validated = $request->validate([
            'unit_kerja_id'        => 'required|exists:unit_kerjas,id',
            'strategic_pillar_id'  => 'nullable|exists:strategic_pillars,id',
            'domain_category_id'   => 'nullable|exists:master_references,id',
            'curriculum_version'   => 'required|string|max:100',
            'code'                 => 'required|string|max:50',
            'description'          => 'required|string',
            'target_passing_score' => 'required|numeric|min:0|max:100',
            'is_active'            => 'boolean',
        ]);

        $outcome = ObeProgramOutcome::create($validated);
        return $this->successResponse($outcome, 'Rumusan CPL berhasil ditambahkan', 201);
    }

    public function updateOutcome(Request $request, $id)
    {
        $outcome = ObeProgramOutcome::findOrFail($this->resolveId($id));

        $validated = $request->validate([
            'strategic_pillar_id'  => 'nullable|exists:strategic_pillars,id',
            'domain_category_id'   => 'nullable|exists:master_references,id',
            'curriculum_version'   => 'required|string|max:100',
            'code'                 => 'required|string|max:50',
            'description'          => 'required|string',
            'target_passing_score' => 'required|numeric|min:0|max:100',
            'is_active'            => 'boolean',
        ]);

        $outcome->update($validated);
        return $this->successResponse($outcome, 'Rumusan CPL berhasil diperbarui');
    }

    public function destroyOutcome($id)
    {
        ObeProgramOutcome::findOrFail($this->resolveId($id))->delete();
        return $this->successResponse(null, 'Rumusan CPL dihapus');
    }

    // --- 2. PENGUKURAN KETERCAPAIAN CPL & RENCANA CQI ---
    public function indexAssessments(Request $request)
    {
        $query = ObeOutcomeAssessment::with(['programOutcome.unitKerja', 'submitter']);

        if ($request->filled('obe_program_outcome_id')) {
            $query->where('obe_program_outcome_id', $this->resolveId($request->obe_program_outcome_id));
        }

        return $this->successResponse($query->latest()->get());
    }

    public function storeAssessment(Request $request)
    {
        $validated = $request->validate([
            'obe_program_outcome_id'     => 'required|exists:obe_program_outcomes,id',
            'academic_year'              => 'required|string|max:20',
            'semester'                   => 'required|string|max:20',
            'cohort_year'                => 'nullable|string|max:10',
            'achieved_score'             => 'required|numeric|min:0|max:100',
            'passing_student_percentage' => 'nullable|numeric|min:0|max:100',
            'evaluation_analysis'        => 'nullable|string',
            'cqi_action_plan'            => 'nullable|string',
            'evidence_file'              => 'nullable|file|mimes:pdf,xls,xlsx,doc,docx|max:10240',
        ]);

        $filePath = null;
        if ($request->hasFile('evidence_file')) {
            $filePath = $request->file('evidence_file')->store('rektor/obe-portfolios/' . date('Y'), 'public');
        }

        $assessment = ObeOutcomeAssessment::create([
            'obe_program_outcome_id'     => $validated['obe_program_outcome_id'],
            'academic_year'              => $validated['academic_year'],
            'semester'                   => $validated['semester'],
            'cohort_year'                => $validated['cohort_year'] ?? null,
            'achieved_score'             => $validated['achieved_score'],
            'passing_student_percentage' => $validated['passing_student_percentage'] ?? 0,
            'evaluation_analysis'        => $validated['evaluation_analysis'] ?? null,
            'cqi_action_plan'            => $validated['cqi_action_plan'] ?? null,
            'evidence_file_path'         => $filePath,
            'submitted_by'               => Auth::id(),
        ]);

        return $this->successResponse($assessment, 'Hasil evaluasi CPL & CQI berhasil disimpan', 201);
    }

    public function destroyAssessment($id)
    {
        $assessment = ObeOutcomeAssessment::findOrFail($this->resolveId($id));
        if ($assessment->evidence_file_path && Storage::disk('public')->exists($assessment->evidence_file_path)) {
            Storage::disk('public')->delete($assessment->evidence_file_path);
        }
        $assessment->delete();

        return $this->successResponse(null, 'Data pengukuran CPL dihapus');
    }
}