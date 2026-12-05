<?php

namespace App\Services\Kepegawaian;

use App\Models\Kepegawaian\Cuti;
use App\Models\Kepegawaian\JenisCuti;
use App\Models\Kepegawaian\Karyawan;
use App\Models\Kepegawaian\Perizinan;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class CutiIzinService
{
    public static function hasKepegawaianRole(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $user->getRoleNames()
            ->contains(fn ($role) => strtolower((string) $role) === 'kepegawaian');
    }

    public static function canManageJenisCuti(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $user->getRoleNames()
            ->contains(fn ($role) => in_array(strtolower((string) $role), ['super admin', 'super-admin', 'kepegawaian'], true));
    }

    public static function canUserRequestCuti(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        $allowed = collect(config('kepegawaian.cuti.allowed_roles', []))
            ->map(fn ($r) => strtolower(trim((string) $r)))
            ->filter()
            ->all();

        $userRoles = $user->getRoleNames()
            ->map(fn ($r) => strtolower(trim((string) $r)))
            ->all();

        if (empty($allowed)) {
            return true;
        }

        return !empty(array_intersect($userRoles, $allowed));
    }

    public static function getManagedUnitIds(?User $user): array
    {
        if (!$user) {
            return [];
        }

        return $user->unitKerjaYangDipegang()
            ->pluck('unit_kerjas.id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Memastikan tabel jenis_cutis terisi default dari config jika baru dimigrasi dan masih kosong.
     */
    public static function ensureDefaultJenisCutiSeeded(): bool
    {
        try {
            if (!Schema::hasTable('jenis_cutis')) {
                return false;
            }

            if (JenisCuti::count() === 0) {
                $defaults = config('kepegawaian.cuti.types', []);
                $annualQuota = (int) config('kepegawaian.cuti.annual_quota_days', 12);
                $monthlyLimit = (int) config('kepegawaian.cuti.annual_monthly_limit_days', 2);
                $order = 1;

                foreach ($defaults as $key => $meta) {
                    $isAnnual = !empty($meta['counts_toward_annual_quota']);
                    JenisCuti::create([
                        'nama'                       => $meta['label'] ?? $key,
                        'counts_toward_annual_quota' => $isAnnual,
                        'max_per_year'               => $isAnnual ? $annualQuota : ($meta['max_per_year'] ?? null),
                        'max_per_month'              => $isAnnual ? $monthlyLimit : ($meta['max_per_month'] ?? null),
                        'max_days_per_request'       => $meta['max_days_per_request'] ?? null,
                        'keterangan'                 => $meta['description'] ?? null,
                        'is_active'                  => true,
                        'sort_order'                 => $order++,
                    ]);
                }
            }

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function getCutiTypes(bool $onlyActive = true): array
    {
        if (self::ensureDefaultJenisCutiSeeded()) {
            $query = JenisCuti::query()->orderBy('sort_order')->orderBy('id');
            if ($onlyActive) {
                $query->where('is_active', true);
            }

            $rows = $query->get();
            if ($rows->isNotEmpty() || !$onlyActive) {
                $mapped = [];
                foreach ($rows as $row) {
                    $mapped[$row->nama] = [
                        'id'                         => $row->id,
                        'label'                      => $row->nama,
                        'counts_toward_annual_quota' => (bool) $row->counts_toward_annual_quota,
                        'max_per_year'               => $row->max_per_year,
                        'max_per_month'              => $row->max_per_month,
                        'max_days_per_request'       => $row->max_days_per_request,
                        'description'                => $row->keterangan ?? '',
                        'is_active'                  => (bool) $row->is_active,
                    ];
                }
                return $mapped;
            }
        }

        return config('kepegawaian.cuti.types', []);
    }

    public static function getAnnualQuotaLimits(): array
    {
        $annualQuota = (int) config('kepegawaian.cuti.annual_quota_days', 12);
        $monthlyLimit = (int) config('kepegawaian.cuti.annual_monthly_limit_days', 2);

        $types = self::getCutiTypes(false);
        foreach ($types as $meta) {
            if (!empty($meta['counts_toward_annual_quota'])) {
                if (!empty($meta['max_per_year'])) {
                    $annualQuota = (int) $meta['max_per_year'];
                }
                if (!empty($meta['max_per_month'])) {
                    $monthlyLimit = (int) $meta['max_per_month'];
                }
                break;
            }
        }

        return [
            'annual'  => $annualQuota,
            'monthly' => $monthlyLimit,
        ];
    }

    public static function isAnnualQuotaType(string $jenisCuti): bool
    {
        $types = self::getCutiTypes(false);
        if (isset($types[$jenisCuti])) {
            return (bool) ($types[$jenisCuti]['counts_toward_annual_quota'] ?? false);
        }

        return strcasecmp(trim($jenisCuti), 'Cuti Tahunan') === 0;
    }

    /**
     * Memecah jumlah hari cuti ke masing-masing bulan (YYYY-MM) berdasarkan rentang tanggal.
     */
    public static function splitDaysByMonth(string $startDate, string $endDate, int $jumlahHari): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();

        if ($end->lt($start)) {
            return [$start->format('Y-m') => max(0, $jumlahHari)];
        }

        $period = CarbonPeriod::create($start, $end);
        $monthBuckets = [];
        $assigned = 0;

        foreach ($period as $date) {
            if ($assigned >= $jumlahHari) {
                break;
            }
            $ym = $date->format('Y-m');
            $monthBuckets[$ym] = ($monthBuckets[$ym] ?? 0) + 1;
            $assigned++;
        }

        if ($assigned < $jumlahHari) {
            $firstMonth = $start->format('Y-m');
            $monthBuckets[$firstMonth] = ($monthBuckets[$firstMonth] ?? 0) + ($jumlahHari - $assigned);
        }

        return $monthBuckets;
    }

    /**
     * Validasi aturan kuota Cuti Tahunan & batas per jenis cuti.
     */
    public static function validateCutiQuota(
        string $karyawanUserId,
        string $jenisCuti,
        string $startDate,
        string $endDate,
        int $jumlahHari,
        ?int $ignoreCutiId = null
    ): ?string {
        $types = self::getCutiTypes(false);
        $typeConfig = $types[$jenisCuti] ?? null;

        if ($typeConfig && !empty($typeConfig['max_days_per_request'])) {
            $maxReq = (int) $typeConfig['max_days_per_request'];
            if ($jumlahHari > $maxReq) {
                return "Pengajuan {$jenisCuti} maksimal {$maxReq} hari per pengajuan.";
            }
        }

        $isAnnual = self::isAnnualQuotaType($jenisCuti);
        $limits = self::getAnnualQuotaLimits();

        $annualLimit = $isAnnual
            ? ($typeConfig['max_per_year'] ?? $limits['annual'])
            : ($typeConfig['max_per_year'] ?? null);

        $monthlyLimit = $isAnnual
            ? ($typeConfig['max_per_month'] ?? $limits['monthly'])
            : ($typeConfig['max_per_month'] ?? null);

        if (!$annualLimit && !$monthlyLimit) {
            return null;
        }

        $targetMonths = self::splitDaysByMonth($startDate, $endDate, $jumlahHari);
        $yearsNeeded = collect(array_keys($targetMonths))
            ->map(fn ($ym) => (int) substr($ym, 0, 4))
            ->unique()
            ->values();

        if ($isAnnual) {
            $annualNames = collect($types)
                ->filter(fn ($m) => !empty($m['counts_toward_annual_quota']))
                ->keys()
                ->push('Cuti Tahunan')
                ->unique()
                ->values()
                ->all();

            $existing = Cuti::where('user_id', $karyawanUserId)
                ->whereIn('jenis_cuti', $annualNames)
                ->whereIn('status', ['Pending', 'Disetujui'])
                ->when($ignoreCutiId, fn ($q) => $q->where('id', '!=', $ignoreCutiId))
                ->where(function ($q) use ($yearsNeeded) {
                    foreach ($yearsNeeded as $yr) {
                        $q->orWhereYear('tanggal_mulai', $yr)
                          ->orWhereYear('tanggal_selesai', $yr);
                    }
                })
                ->get();
        } else {
            $existing = Cuti::where('user_id', $karyawanUserId)
                ->where('jenis_cuti', $jenisCuti)
                ->whereIn('status', ['Pending', 'Disetujui'])
                ->when($ignoreCutiId, fn ($q) => $q->where('id', '!=', $ignoreCutiId))
                ->where(function ($q) use ($yearsNeeded) {
                    foreach ($yearsNeeded as $yr) {
                        $q->orWhereYear('tanggal_mulai', $yr)
                          ->orWhereYear('tanggal_selesai', $yr);
                    }
                })
                ->get();
        }

        $usedByYear = [];
        $usedByMonth = [];

        foreach ($existing as $row) {
            $buckets = self::splitDaysByMonth($row->tanggal_mulai, $row->tanggal_selesai, (int) $row->jumlah_hari);
            foreach ($buckets as $ym => $days) {
                $yr = (int) substr($ym, 0, 4);
                $usedByYear[$yr] = ($usedByYear[$yr] ?? 0) + $days;
                $usedByMonth[$ym] = ($usedByMonth[$ym] ?? 0) + $days;
            }
        }

        if ($monthlyLimit) {
            foreach ($targetMonths as $ym => $days) {
                $alreadyMonth = $usedByMonth[$ym] ?? 0;
                if ($alreadyMonth + $days > $monthlyLimit) {
                    $monthLabel = Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y');
                    $sisaBulan = max(0, $monthlyLimit - $alreadyMonth);
                    return "Batas {$jenisCuti} maksimal {$monthlyLimit} hari per bulan. Pada {$monthLabel} sudah terpakai/pending {$alreadyMonth} hari (sisa bulan ini: {$sisaBulan} hari).";
                }
            }
        }

        if ($annualLimit) {
            $reqByYear = [];
            foreach ($targetMonths as $ym => $days) {
                $yr = (int) substr($ym, 0, 4);
                $reqByYear[$yr] = ($reqByYear[$yr] ?? 0) + $days;
            }

            foreach ($reqByYear as $yr => $days) {
                $alreadyYear = $usedByYear[$yr] ?? 0;
                if ($alreadyYear + $days > $annualLimit) {
                    $sisaTahun = max(0, $annualLimit - $alreadyYear);
                    return "Kuota {$jenisCuti} tahun {$yr} maksimal {$annualLimit} hari. Sudah terpakai/pending {$alreadyYear} hari (sisa kuota: {$sisaTahun} hari).";
                }
            }
        }

        return null;
    }

    /**
     * Ringkasan kuota cuti & izin untuk satu karyawan pada tahun tertentu.
     */
    public static function getEmployeeSummary(string $karyawanUserId, ?int $year = null, ?int $month = null): array
    {
        $year = $year ?? (int) date('Y');
        $month = $month ?? (int) date('n');
        $ymKey = sprintf('%04d-%02d', $year, $month);

        $cutis = Cuti::where('user_id', $karyawanUserId)
            ->where(function ($q) use ($year) {
                $q->whereYear('tanggal_mulai', $year)
                  ->orWhereYear('tanggal_selesai', $year);
            })
            ->get();

        $izinQuery = Perizinan::where('user_id', $karyawanUserId)
            ->whereYear('tanggal_izin', $year)
            ->get();

        return self::buildSummaryFromCollections($cutis, $izinQuery, $year, $ymKey);
    }

    /**
     * Batch ringkasan cuti & izin untuk daftar karyawan (menghindari N+1 query).
     */
    public static function getBatchEmployeeSummaries(Collection $karyawanUserIds, ?int $year = null): array
    {
        $year = $year ?? (int) date('Y');
        $ymKey = sprintf('%04d-%02d', $year, (int) date('n'));
        $ids = $karyawanUserIds->filter()->unique()->values();

        if ($ids->isEmpty()) {
            return [];
        }

        $cutisGrouped = Cuti::whereIn('user_id', $ids)
            ->where(function ($q) use ($year) {
                $q->whereYear('tanggal_mulai', $year)
                  ->orWhereYear('tanggal_selesai', $year);
            })
            ->get()
            ->groupBy('user_id');

        $izinsGrouped = Perizinan::whereIn('user_id', $ids)
            ->whereYear('tanggal_izin', $year)
            ->get()
            ->groupBy('user_id');

        $result = [];
        foreach ($ids as $uid) {
            $result[$uid] = self::buildSummaryFromCollections(
                $cutisGrouped->get($uid, collect()),
                $izinsGrouped->get($uid, collect()),
                $year,
                $ymKey
            );
        }

        return $result;
    }

    private static function buildSummaryFromCollections(Collection $cutis, Collection $izins, int $year, string $ymKey): array
    {
        $limits = self::getAnnualQuotaLimits();
        $annualQuota = $limits['annual'];
        $monthlyLimit = $limits['monthly'];

        $activeCutis = $cutis->whereIn('status', ['Pending', 'Disetujui']);
        $approvedCutis = $cutis->where('status', 'Disetujui');

        $tahunanKali = 0;
        $tahunanHari = 0;
        $tahunanHariBulanIni = 0;
        $tambahanKali = 0;
        $tambahanHari = 0;

        foreach ($activeCutis as $c) {
            if (self::isAnnualQuotaType((string) $c->jenis_cuti)) {
                $tahunanKali++;
                $buckets = self::splitDaysByMonth($c->tanggal_mulai, $c->tanggal_selesai, (int) $c->jumlah_hari);
                foreach ($buckets as $ym => $days) {
                    if ((int) substr($ym, 0, 4) === $year) {
                        $tahunanHari += $days;
                    }
                    if ($ym === $ymKey) {
                        $tahunanHariBulanIni += $days;
                    }
                }
            } else {
                $tambahanKali++;
                $tambahanHari += (int) $c->jumlah_hari;
            }
        }

        $sisaKuota = max(0, $annualQuota - $tahunanHari);
        $sisaBulanIni = max(0, $monthlyLimit - $tahunanHariBulanIni);

        $izinActive = $izins->whereIn('status', ['Pending', 'Disetujui']);
        $izinDisetujui = $izins->where('status', 'Disetujui')->count();
        $izinPending = $izins->where('status', 'Pending')->count();

        return [
            'tahun'                  => $year,
            'kuota_tahunan'          => $annualQuota,
            'batas_bulanan'          => $monthlyLimit,
            'cuti_tahunan_kali'      => $tahunanKali,
            'cuti_tahunan_hari'      => $tahunanHari,
            'cuti_tahunan_bulan_ini' => $tahunanHariBulanIni,
            'sisa_kuota_cuti'        => $sisaKuota,
            'sisa_kuota_bulan_ini'   => $sisaBulanIni,
            'cuti_tambahan_kali'     => $tambahanKali,
            'cuti_tambahan_hari'     => $tambahanHari,
            'total_cuti_kali'        => $activeCutis->count(),
            'total_cuti_hari'        => $tahunanHari + $tambahanHari,
            'cuti_disetujui_kali'    => $approvedCutis->count(),
            'cuti_pending_kali'      => $cutis->where('status', 'Pending')->count(),
            'total_izin_kali'        => $izinActive->count(),
            'izin_disetujui_kali'    => $izinDisetujui,
            'izin_pending_kali'      => $izinPending,
        ];
    }

    /**
     * Ringkasan untuk Notice Dashboard (Persetujuan Pending Cuti & Izin + Ringkasan Pribadi User).
     */
    public static function getDashboardNoticeData(?User $user): array
    {
        if (!$user) {
            return [];
        }

        $isKepegawaian = self::hasKepegawaianRole($user);
        $managedUnitIds = self::getManagedUnitIds($user);
        $isUnitPj = !empty($managedUnitIds);
        $canApprove = $isKepegawaian || $isUnitPj;

        $pendingCutiCount = 0;
        $pendingCutiItems = collect();
        $pendingIzinCount = 0;
        $pendingIzinItems = collect();

        if ($canApprove) {
            $cutiQuery = Cuti::with(['karyawan.unitKerja'])->where('status', 'Pending');
            $izinQuery = Perizinan::with(['karyawan.unitKerja'])->where('status', 'Pending');

            if (!$isKepegawaian) {
                $cutiQuery->whereHas('karyawan', fn ($q) => $q->whereIn('unit_kerja_id', $managedUnitIds));
                $izinQuery->whereHas('karyawan', fn ($q) => $q->whereIn('unit_kerja_id', $managedUnitIds));
            }

            $pendingCutiCount = (clone $cutiQuery)->count();
            $pendingCutiItems = $cutiQuery->latest()->limit(5)->get();

            $pendingIzinCount = (clone $izinQuery)->count();
            $pendingIzinItems = $izinQuery->latest()->limit(5)->get();
        }

        $karyawan = Karyawan::where('user_id_login', $user->id)->first();
        $personalSummary = $karyawan
            ? self::getEmployeeSummary($karyawan->user_id)
            : null;

        return [
            'can_approve'        => $canApprove,
            'is_kepegawaian'     => $isKepegawaian,
            'is_unit_pj'         => $isUnitPj,
            'pending_cuti_count' => $pendingCutiCount,
            'pending_cuti_items' => $pendingCutiItems,
            'pending_izin_count' => $pendingIzinCount,
            'pending_izin_items' => $pendingIzinItems,
            'can_request_cuti'   => self::canUserRequestCuti($user),
            'has_karyawan'       => (bool) $karyawan,
            'personal_summary'   => $personalSummary,
        ];
    }
}
