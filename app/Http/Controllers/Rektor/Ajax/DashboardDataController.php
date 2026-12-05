<?php

namespace App\Http\Controllers\Rektor\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Kepegawaian\UnitKerja;
use App\Models\Rektor\RectorProgram;
use App\Models\Rektor\ProgramUnitTarget;
use App\Models\Rektor\ProgramRealization;
use App\Models\Rektor\ExecutiveDisposition;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;

class DashboardDataController extends Controller
{
    use RektorAjaxResponse;

    public function summary(Request $request)
    {
        $year = $request->input('fiscal_year', date('Y'));
        $unitId = $request->input('unit_kerja_id');

        $totalPrograms = RectorProgram::where('is_active', true)->count();

        $targetQuery = ProgramUnitTarget::with(['status', 'unitKerja'])
            ->withSum('realizations', 'achieved_value')
            ->withSum('realizations', 'budget_absorbed')
            ->where('fiscal_year', $year);

        if ($unitId) {
            $targetQuery->where('unit_kerja_id', $unitId);
        }

        $targets = $targetQuery->get();

        // 1. Hitung distribusi status Traffic Light secara dinamis
        $statusBreakdown = $targets->groupBy(fn($t) => $t->status->name ?? 'Belum Dinilai')
            ->map(fn($group) => [
                'count' => $group->count(),
                'color' => $group->first()->status->color_hex ?? '#94A3B8',
            ]);

        // 2. Leaderboard Capaian per Unit Kerja (dikelompokkan langsung dari target)
        $unitLeaderboard = $targets->groupBy('unit_kerja_id')
            ->map(function ($unitTargets) {
                $unitName = $unitTargets->first()->unitKerja->nama_unit ?? 'Unit Tidak Diketahui';
                $totalTarget = $unitTargets->sum('target_annual');
                $totalAchieved = $unitTargets->sum('realizations_sum_achieved_value');
                $percentage = $totalTarget > 0 ? round(($totalAchieved / $totalTarget) * 100, 2) : 0;

                return [
                    'unit_name'       => $unitName,
                    'program_count'   => $unitTargets->count(),
                    'achievement_pct' => min(100, $percentage),
                ];
            })
            ->sortByDesc('achievement_pct')
            ->values();

        // 3. Hitung total serapan anggaran sesuai filter target
        $absorbedBudget = $targets->sum('realizations_sum_budget_absorbed');

        return $this->successResponse([
            'kpi_cards' => [
                'total_programs'       => $totalPrograms,
                'total_unit_targets'   => $targets->count(),
                'total_budget'         => $targets->sum('budget_allocated'),
                'absorbed_budget'      => $absorbedBudget,
                'pending_dispositions' => ExecutiveDisposition::where('is_resolved', false)->count(),
            ],
            'traffic_light'    => $statusBreakdown,
            'unit_leaderboard' => $unitLeaderboard,
        ]);
    }
}