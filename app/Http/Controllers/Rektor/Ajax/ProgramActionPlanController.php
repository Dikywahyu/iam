<?php

namespace App\Http\Controllers\Rektor\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Rektor\ProgramActionPlan;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;

class ProgramActionPlanController extends Controller
{
    use RektorAjaxResponse;

    public function index(Request $request)
    {
        $query = ProgramActionPlan::with([
            'programUnitTarget.rectorProgram',
            'programUnitTarget.unitKerja',
            'picUser',
            'status',
        ])
        ->withCount('realizations')
        ->withSum('realizations', 'achieved_value');

        if ($request->filled('program_unit_target_id')) {
            $query->where('program_unit_target_id', $this->resolveId($request->program_unit_target_id));
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        return $this->successResponse($query->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_unit_target_id' => 'required|exists:program_unit_targets,id',
            'pic_user_id'            => 'nullable|exists:users,id',
            'activity_name'          => 'required|string|max:255',
            'start_date'             => 'nullable|date',
            'end_date'               => 'nullable|date|after_or_equal:start_date',
            'budget_needed'          => 'nullable|numeric|min:0',
            'completion_percentage'  => 'nullable|numeric|min:0|max:100',
            'status_id'              => 'nullable|exists:master_references,id',
        ]);

        $plan = ProgramActionPlan::create($validated);
        return $this->successResponse($plan, 'Rencana aksi berhasil ditambahkan', 201);
    }

    public function show($id)
    {
        $plan = ProgramActionPlan::with(['programUnitTarget', 'picUser', 'status'])
            ->findOrFail($this->resolveId($id));

        return $this->successResponse($plan);
    }

    public function update(Request $request, $id)
    {
        $plan = ProgramActionPlan::findOrFail($this->resolveId($id));

        $validated = $request->validate([
            'pic_user_id'           => 'nullable|exists:users,id',
            'activity_name'         => 'required|string|max:255',
            'start_date'            => 'nullable|date',
            'end_date'              => 'nullable|date|after_or_equal:start_date',
            'budget_needed'         => 'nullable|numeric|min:0',
            'completion_percentage' => 'nullable|numeric|min:0|max:100',
            'status_id'             => 'nullable|exists:master_references,id',
        ]);

        $plan->update($validated);
        return $this->successResponse($plan, 'Rencana aksi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $plan = ProgramActionPlan::findOrFail($this->resolveId($id));
        $plan->delete();

        return $this->successResponse(null, 'Rencana aksi berhasil dihapus');
    }
}