<?php

namespace App\Http\Controllers\Rektor\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Rektor\MasterReference;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;

class MasterReferenceController extends Controller
{
    use RektorAjaxResponse;

    public function index(Request $request)
    {
        $query = MasterReference::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $data = $query->orderBy('category')->orderBy('sort_order')->get();
        return $this->successResponse($data);
    }

    // Endpoint khusus dropdown Select2
    public function select2(string $category)
    {
        $items = MasterReference::category($category)
            ->get(['id', 'code', 'name', 'color_hex'])
            ->map(fn($item) => [
                'id'    => $item->id,
                'text'  => "{$item->name} ({$item->code})",
                'color' => $item->color_hex,
            ]);

        return $this->successResponse($items);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category'     => 'required|string|max:100',
            'code'         => 'required|string|max:50',
            'name'         => 'required|string|max:150',
            'color_hex'    => 'nullable|string|max:20',
            'score_weight' => 'nullable|numeric|min:0|max:100',
            'sort_order'   => 'nullable|integer',
            'is_active'    => 'boolean',
        ]);

        $ref = MasterReference::create($validated);
        return $this->successResponse($ref, 'Referensi berhasil ditambahkan', 201);
    }

    public function show($id)
    {
        $ref = MasterReference::findOrFail($this->resolveId($id));
        return $this->successResponse($ref);
    }

    public function update(Request $request, $id)
    {
        $ref = MasterReference::findOrFail($this->resolveId($id));

        $validated = $request->validate([
            'code'         => 'required|string|max:50',
            'name'         => 'required|string|max:150',
            'color_hex'    => 'nullable|string|max:20',
            'score_weight' => 'nullable|numeric|min:0|max:100',
            'sort_order'   => 'nullable|integer',
            'is_active'    => 'boolean',
        ]);

        $ref->update($validated);
        return $this->successResponse($ref, 'Referensi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $ref = MasterReference::findOrFail($this->resolveId($id));
        $ref->delete(); // Soft delete agar histori transaksi lama aman
        return $this->successResponse(null, 'Referensi berhasil dihapus');
    }
}