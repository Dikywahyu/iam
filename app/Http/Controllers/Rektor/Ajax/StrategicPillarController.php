<?php

namespace App\Http\Controllers\Rektor\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Rektor\StrategicPillar;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;

class StrategicPillarController extends Controller
{
    use RektorAjaxResponse;

    public function index(Request $request)
    {
        $query = StrategicPillar::with(['renstraPeriod', 'parent', 'ikuCategory']);

        if ($request->filled('renstra_period_id')) {
            $query->where('renstra_period_id', $request->renstra_period_id);
        }

        return $this->successResponse($query->orderBy('sort_order')->get());
    }

    // Mengembalikan struktur hierarki bersarang (Misi -> Sasaran -> IKU)
    public function tree(Request $request)
    {
        $pillars = StrategicPillar::with(['children.children', 'ikuCategory'])
            ->whereNull('parent_id')
            ->when($request->filled('renstra_period_id'), fn($q) => $q->where('renstra_period_id', $request->renstra_period_id))
            ->orderBy('sort_order')
            ->get();

        return $this->successResponse($pillars);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'renstra_period_id' => 'required|exists:renstra_periods,id',
            'parent_id'         => 'nullable|exists:strategic_pillars,id',
            'iku_category_id'   => 'nullable|exists:master_references,id',
            'code'              => 'required|string|max:50',
            'title'             => 'required|string',
            'description'       => 'nullable|string',
            'sort_order'        => 'nullable|integer',
            'is_active'         => 'boolean',
        ]);

        $pillar = StrategicPillar::create($validated);
        return $this->successResponse($pillar, 'Pilar strategis / IKU berhasil ditambahkan', 201);
    }

    public function show($id)
    {
        $pillar = StrategicPillar::with(['parent', 'ikuCategory'])->findOrFail($this->resolveId($id));
        return $this->successResponse($pillar);
    }

    public function update(Request $request, $id)
    {
        $pillar = StrategicPillar::findOrFail($this->resolveId($id));

        $validated = $request->validate([
            'parent_id'       => 'nullable|exists:strategic_pillars,id',
            'iku_category_id' => 'nullable|exists:master_references,id',
            'code'            => 'required|string|max:50',
            'title'           => 'required|string',
            'description'     => 'nullable|string',
            'sort_order'      => 'nullable|integer',
            'is_active'       => 'boolean',
        ]);

        $pillar->update($validated);
        return $this->successResponse($pillar, 'Pilar strategis / IKU berhasil diperbarui');
    }

    public function destroy($id)
    {
        $pillar = StrategicPillar::findOrFail($this->resolveId($id));
        $pillar->delete();
        return $this->successResponse(null, 'Pilar strategis / IKU berhasil dihapus');
    }
}