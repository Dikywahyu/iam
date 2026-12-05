<?php

namespace App\Http\Controllers\Rektor\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Rektor\RenstraPeriod;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RenstraPeriodController extends Controller
{
    use RektorAjaxResponse;

    public function index()
    {
        $periods = RenstraPeriod::orderByDesc('start_year')->get();
        return $this->successResponse($periods);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'       => 'required|string|max:50|unique:renstra_periods,code',
            'name'       => 'required|string|max:150',
            'start_year' => 'required|digits:4|integer',
            'end_year'   => 'required|digits:4|integer|gte:start_year',
            'is_active'  => 'nullable|boolean',
        ]);

        return DB::transaction(function () use ($validated) {
            $isActive = !empty($validated['is_active']);

            if ($isActive) {
                RenstraPeriod::where('is_active', true)->update(['is_active' => false]);
            }

            $period = RenstraPeriod::create([
                'code'       => $validated['code'],
                'name'       => $validated['name'],
                'start_year' => $validated['start_year'],
                'end_year'   => $validated['end_year'],
                'is_active'  => $isActive,
            ]);

            return $this->successResponse($period, 'Periode Renstra berhasil ditambahkan', 201);
        });
    }

    public function show($id)
    {
        $period = RenstraPeriod::findOrFail($this->resolveId($id));
        return $this->successResponse($period);
    }

    public function update(Request $request, $id)
    {
        $period = RenstraPeriod::findOrFail($this->resolveId($id));

        $validated = $request->validate([
            'code'       => 'required|string|max:50|unique:renstra_periods,code,' . $period->id,
            'name'       => 'required|string|max:150',
            'start_year' => 'required|digits:4|integer',
            'end_year'   => 'required|digits:4|integer|gte:start_year',
            'is_active'  => 'nullable|boolean',
        ]);

        return DB::transaction(function () use ($period, $validated) {
            $isActive = !empty($validated['is_active']);

            if ($isActive) {
                RenstraPeriod::where('id', '!=', $period->id)->update(['is_active' => false]);
            }

            $period->update([
                'code'       => $validated['code'],
                'name'       => $validated['name'],
                'start_year' => $validated['start_year'],
                'end_year'   => $validated['end_year'],
                'is_active'  => $isActive,
            ]);

            return $this->successResponse($period, 'Periode Renstra berhasil diperbarui');
        });
    }

    public function setActive($id)
    {
        $period = RenstraPeriod::findOrFail($this->resolveId($id));

        DB::transaction(function () use ($period) {
            RenstraPeriod::where('id', '!=', $period->id)->update(['is_active' => false]);
            $period->update(['is_active' => true]);
        });

        return $this->successResponse($period, "Periode {$period->name} berhasil diaktifkan");
    }

    public function destroy($id)
    {
        $period = RenstraPeriod::findOrFail($this->resolveId($id));
        $period->delete();

        return $this->successResponse(null, 'Periode Renstra berhasil dihapus');
    }
}