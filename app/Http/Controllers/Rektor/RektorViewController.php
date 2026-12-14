<?php

namespace App\Http\Controllers\Rektor;

use App\Http\Controllers\Controller;
use App\Models\Kepegawaian\UnitKerja;
use App\Models\Rektor\RenstraPeriod;
use App\Models\Rektor\MasterReference;
use App\Models\Rektor\RectorProgram;
use App\Traits\RektorAjaxResponse;

class RektorViewController extends Controller
{
    use RektorAjaxResponse;

    public function dashboard()
    {
        $periods = RenstraPeriod::orderByDesc('start_year')->get();
        $activePeriod = $periods->where('is_active', true)->first();
        $units = UnitKerja::where('is_active', true)->orderBy('sort_order')->get();

        return view('rektor.dashboard', compact('periods', 'activePeriod', 'units'));
    }
    
    public function kanbanUnit()
    {
        $user = auth()->user();
    
        // Ambil unit yang didelegasikan ke user; jika Super Admin/Rektor tanpa unit spesifik, tampilkan semua
        $myUnits = $user->unitKerjaYangDipegang()->where('is_active', true)->orderBy('sort_order')->get();
        $units = $myUnits->isNotEmpty()
            ? $myUnits
            : UnitKerja::where('is_active', true)->orderBy('sort_order')->get();
    
        $verificationStatuses = MasterReference::category('verification_status')->get();
        $evidenceTypes = MasterReference::category('evidence_type')->get();
        
        $userRoles = $user->getRoleNames()->map(fn($r) => strtolower(trim((string) $r)))->toArray();
        $canVerifyLpm = !empty(array_intersect($userRoles, ['lpm', 'super admin', 'super-admin']))
            || $user->can('rektor-realisasi-verify');
         
    
        return view('rektor.monitoring.kanban', compact(
            'units',
            'verificationStatuses',
            'evidenceTypes',
            'canVerifyLpm'
        ));
    }

    public function renstraPeriods()
    {
        return view('rektor.master.renstra');
    }

    // 1. Perbarui array $categories di method masterReferences():
    public function masterReferences(string $category = 'progress_status')
    {
        $categories = [
            'progress_status'       => 'Status Progres (Traffic Light)',
            'measurement_unit'      => 'Satuan Pengukuran Target',
            'iku_type'              => 'Kategori Indikator (IKU / IKT)',
            'evidence_type'         => 'Jenis Dokumen Bukti',
            'program_priority'      => 'Prioritas Program Kerja',
            'verification_status'   => 'Status Verifikasi LPM',
            'amia_finding_category' => 'Kategori Temuan AMIA (KS/OB/KTS)',
            'amia_ptk_status'       => 'Status PTK AMIA',
            'obe_domain'            => 'Domain CPL OBE',
        ];
    
        return view('rektor.master.references', compact('category', 'categories'));
    }
    
    // 2. Tambahkan 2 method view baru di RektorViewController:
    public function amiaAudit()
    {
        $renstraPeriods = RenstraPeriod::orderByDesc('start_year')->get();
        $auditPeriods   = \App\Models\Rektor\AmiaAuditPeriod::orderByDesc('audit_start_date')->get();
        $units          = UnitKerja::where('is_active', true)->orderBy('sort_order')->get();
        $users          = \App\Models\User::orderBy('name')->get(['id', 'name', 'email']);
        $findingCats    = MasterReference::category('amia_finding_category')->get();
        $ptkStatuses    = MasterReference::category('amia_ptk_status')->get();
    
        return view('rektor.amia.index', compact(
            'renstraPeriods', 'auditPeriods', 'units', 'users', 'findingCats', 'ptkStatuses'
        ));
    }
    
    public function obeOutcomes()
    {
        $units      = UnitKerja::where('is_active', true)->orderBy('sort_order')->get();
        $pillars    = \App\Models\Rektor\StrategicPillar::where('is_active', true)->orderBy('code')->get();
        $obeDomains = MasterReference::category('obe_domain')->get();
    
        return view('rektor.obe.index', compact('units', 'pillars', 'obeDomains'));
    }

    public function strategicPillars()
    {
        $periods = RenstraPeriod::orderByDesc('start_year')->get();
        $ikuCategories = MasterReference::category('iku_type')->get();

        return view('rektor.master.pillars', compact('periods', 'ikuCategories'));
    }

    public function rectorPrograms()
    {
        $periods = RenstraPeriod::orderByDesc('start_year')->get();
        $units = UnitKerja::where('is_active', true)->orderBy('sort_order')->get();
        $priorities = MasterReference::category('program_priority')->get();

        return view('rektor.programs.index', compact('periods', 'units', 'priorities'));
    }

    public function programTargets(string $hashid)
    {
        $program = RectorProgram::with(['renstraPeriod', 'strategicPillar', 'leadUnitKerja'])
            ->findOrFail($this->resolveId($hashid));

        $units = UnitKerja::where('is_active', true)->orderBy('sort_order')->get();
        $measurementUnits = MasterReference::category('measurement_unit')->get();
        $statuses = MasterReference::category('progress_status')->get();

        return view('rektor.programs.targets', compact('program', 'units', 'measurementUnits', 'statuses'));
    }

    public function realizations()
    {
        $units = UnitKerja::where('is_active', true)->orderBy('sort_order')->get();
        $evidenceTypes = MasterReference::category('evidence_type')->get();
        $verificationStatuses = MasterReference::category('verification_status')->get();

        return view('rektor.monitoring.realizations', compact('units', 'evidenceTypes', 'verificationStatuses'));
    }

    public function dispositions()
    {
        $units = UnitKerja::where('is_active', true)->orderBy('sort_order')->get();
        return view('rektor.monitoring.dispositions', compact('units'));
    }

    public function actionPlans()
    {
        $user = auth()->user();
        $userRoles = $user->getRoleNames()->map(fn($r) => strtolower(trim((string) $r)))->toArray();
        $isTopAdmin = !empty(array_intersect($userRoles, ['super admin', 'super-admin', 'rektor', 'lpm']));

        $myUnits = $user->unitKerjaYangDipegang()->orderBy('sort_order')->get();
        $karyawanUnitId = $user->karyawan?->unit_kerja_id;

        $unitIds = $myUnits->pluck('id')
            ->when($karyawanUnitId, fn ($c) => $c->push((int) $karyawanUnitId))
            ->unique()
            ->values()
            ->all();

        $units = (!$isTopAdmin && !empty($unitIds))
            ? UnitKerja::whereIn('id', $unitIds)->orderBy('sort_order')->get()
            : UnitKerja::where('is_active', true)->orderBy('sort_order')->get();

        $targets = \App\Models\Rektor\ProgramUnitTarget::with(['rectorProgram', 'unitKerja'])
            ->when(!$isTopAdmin && !empty($unitIds), fn ($q) => $q->whereIn('unit_kerja_id', $unitIds))
            ->orderByDesc('fiscal_year')
            ->get();

        // Fallback jika unit user belum memiliki target spesifik, tampilkan semua target aktif agar tetap bisa memilih
        if ($targets->isEmpty() && !$isTopAdmin) {
            $targets = \App\Models\Rektor\ProgramUnitTarget::with(['rectorProgram', 'unitKerja'])
                ->orderByDesc('fiscal_year')
                ->get();
        }

        $users = \App\Models\User::with(['karyawan.unitKerja'])
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $statuses = MasterReference::category('progress_status')->get();

        return view('rektor.monitoring.action_plans', compact('units', 'targets', 'users', 'statuses'));
    }
}