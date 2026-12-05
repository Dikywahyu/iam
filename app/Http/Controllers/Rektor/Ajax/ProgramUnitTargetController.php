<?php

namespace App\Http\Controllers\Rektor\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Rektor\ProgramUnitTarget;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;

class ProgramUnitTargetController extends Controller
{
    use RektorAjaxResponse;

    // 1. Pada method index(), tambahkan withCount agar kartu Kanban menampilkan jumlah disposisi & rencana aksi:
    public function index(Request $request)
    {
        $query = ProgramUnitTarget::with([
            'rectorProgram.strategicPillar',
            'unitKerja.penanggungJawab',
            'measurementUnit',
            'status',
        ])->withSum('realizations', 'achieved_value')
          ->withSum('realizations', 'budget_absorbed')
          ->withCount([
              'actionPlans',
              'dispositions as pending_dispositions_count' => fn($q) => $q->where('is_resolved', false),
          ]);
    
        if ($request->filled('rector_program_id')) {
            $query->where('rector_program_id', $this->resolveId($request->rector_program_id));
        }
        if ($request->filled('unit_kerja_id')) {
            $query->where('unit_kerja_id', $request->unit_kerja_id);
        }
        if ($request->filled('fiscal_year')) {
            $query->where('fiscal_year', $request->fiscal_year);
        }
    
        return $this->successResponse($query->get());
    }
    
    // 2. Tambahkan method baru untuk update status via Drag & Drop Kanban:
    public function updateStatus(Request $request, $id)
    {
        $target = ProgramUnitTarget::findOrFail($this->resolveId($id));
    
        $validated = $request->validate([
            'status_id' => 'nullable|exists:master_references,id',
        ]);
    
        $target->update([
            'status_id' => $validated['status_id'] ?: null,
        ]);
    
        return $this->successResponse($target->load('status'), 'Status progres program berhasil dipindahkan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rector_program_id'   => 'required|exists:rector_programs,id',
            'unit_kerja_id'       => 'required|exists:unit_kerjas,id',
            'fiscal_year'         => 'required|digits:4',
            'measurement_unit_id' => 'required|exists:master_references,id',
            'target_q1'           => 'nullable|numeric|min:0',
            'target_q2'           => 'nullable|numeric|min:0',
            'target_q3'           => 'nullable|numeric|min:0',
            'target_q4'           => 'nullable|numeric|min:0',
            'target_annual'       => 'required|numeric|min:0',
            'budget_allocated'    => 'nullable|numeric|min:0',
            'weight_percentage'   => 'nullable|numeric|min:0|max:100',
            'status_id'           => 'nullable|exists:master_references,id',
            'custom_fields'       => 'nullable|array',
        ]);

        $target = ProgramUnitTarget::create($validated);
        return $this->successResponse($target->load(['unitKerja', 'measurementUnit', 'status']), 'Target unit berhasil ditambahkan', 201);
    }

    public function show($id)
    {
        $target = ProgramUnitTarget::with(['rectorProgram', 'unitKerja', 'measurementUnit', 'status', 'actionPlans', 'realizations.evidences'])
            ->findOrFail($this->resolveId($id));

        return $this->successResponse($target);
    }

    public function update(Request $request, $id)
    {
        $target = ProgramUnitTarget::findOrFail($this->resolveId($id));

        $validated = $request->validate([
            'measurement_unit_id' => 'required|exists:master_references,id',
            'target_q1'           => 'nullable|numeric|min:0',
            'target_q2'           => 'nullable|numeric|min:0',
            'target_q3'           => 'nullable|numeric|min:0',
            'target_q4'           => 'nullable|numeric|min:0',
            'target_annual'       => 'required|numeric|min:0',
            'budget_allocated'    => 'nullable|numeric|min:0',
            'weight_percentage'   => 'nullable|numeric|min:0|max:100',
            'status_id'           => 'nullable|exists:master_references,id',
            'custom_fields'       => 'nullable|array',
        ]);

        $target->update($validated);
        return $this->successResponse($target, 'Target unit berhasil diperbarui');
    }

    public function destroy($id)
    {
        $target = ProgramUnitTarget::findOrFail($this->resolveId($id));
        $target->delete();
        return $this->successResponse(null, 'Target unit berhasil dihapus');
    }
}