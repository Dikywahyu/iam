<?php

namespace App\Http\Controllers\Rektor\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Rektor\RectorProgram;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;

class RectorProgramController extends Controller
{
    use RektorAjaxResponse;

    public function index(Request $request)
    {
        $query = RectorProgram::with(['renstraPeriod', 'strategicPillar', 'leadUnitKerja', 'priority'])
            ->withCount('unitTargets');

        if ($request->filled('renstra_period_id')) {
            $query->where('renstra_period_id', $request->renstra_period_id);
        }
        if ($request->filled('lead_unit_kerja_id')) {
            $query->where('lead_unit_kerja_id', $request->lead_unit_kerja_id);
        }

        return $this->successResponse($query->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'renstra_period_id'   => 'required|exists:renstra_periods,id',
            'strategic_pillar_id' => 'required|exists:strategic_pillars,id',
            'lead_unit_kerja_id'  => 'nullable|exists:unit_kerjas,id',
            'priority_id'         => 'nullable|exists:master_references,id',
            'code'                => 'required|string|max:50|unique:rector_programs,code',
            'title'               => 'required|string|max:255',
            'description'         => 'nullable|string',
            'custom_fields'       => 'nullable|array',
            'is_active'           => 'boolean',
        ]);

        $program = RectorProgram::create($validated);
        return $this->successResponse($program, 'Program kerja rektor berhasil dibuat', 201);
    }

    public function show($id)
    {
        $program = RectorProgram::with(['strategicPillar', 'leadUnitKerja', 'priority', 'unitTargets.unitKerja'])
            ->findOrFail($this->resolveId($id));

        return $this->successResponse($program);
    }

    public function update(Request $request, $id)
    {
        $program = RectorProgram::findOrFail($this->resolveId($id));

        $validated = $request->validate([
            'strategic_pillar_id' => 'required|exists:strategic_pillars,id',
            'lead_unit_kerja_id'  => 'nullable|exists:unit_kerjas,id',
            'priority_id'         => 'nullable|exists:master_references,id',
            'code'                => 'required|string|max:50|unique:rector_programs,code,' . $program->id,
            'title'               => 'required|string|max:255',
            'description'         => 'nullable|string',
            'custom_fields'       => 'nullable|array',
            'is_active'           => 'boolean',
        ]);

        $program->update($validated);
        return $this->successResponse($program, 'Program kerja rektor berhasil diperbarui');
    }

    public function destroy($id)
    {
        $program = RectorProgram::findOrFail($this->resolveId($id));
        $program->delete();
        return $this->successResponse(null, 'Program kerja rektor berhasil dihapus');
    }
}