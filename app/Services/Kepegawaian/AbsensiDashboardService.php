<?php

namespace App\Services\Kepegawaian;

use App\Models\Kepegawaian\Absensi;
use App\Models\Kepegawaian\Karyawan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class AbsensiDashboardService
{
    public static function canUseDashboardAbsensi(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        $allowed = collect(config('kepegawaian.absensi.allowed_roles', ['Tendik', 'Dosen']))
            ->map(fn ($r) => strtolower(trim((string) $r)))
            ->filter()
            ->all();

        $userRoles = $user->getRoleNames()
            ->map(fn ($r) => strtolower(trim((string) $r)))
            ->all();

        return !empty(array_intersect($userRoles, $allowed));
    }

    public static function resolveKaryawan(?User $user): ?Karyawan
    {
        if (!$user) {
            return null;
        }

        return Karyawan::where('user_id_login', $user->id)->first();
    }

    /**
     * Hitung jarak permukaan bumi (meter) menggunakan rumus Haversine.
     */
    public static function calculateDistanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000.0;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Format waktu_tap agar aman mengikuti tipe kolom aktual di database (time/string vs datetime).
     */
    public static function formatWaktuTapForColumn(Carbon $timestamp): string
    {
        try {
            $columnType = strtolower((string) Schema::getColumnType('absensis', 'waktu_tap'));
            if (str_contains($columnType, 'datetime') || str_contains($columnType, 'timestamp')) {
                return $timestamp->format('Y-m-d H:i:s');
            }
        } catch (\Throwable $e) {
            // Fallback ke HH:MM:SS agar kompatibel dengan format sync API
        }

        return $timestamp->format('H:i:s');
    }

    public static function getTargetJamMingguan(User $user, ?Karyawan $karyawan = null): int
    {
        $isDosenRole = $user->getRoleNames()
            ->contains(fn ($r) => strtolower(trim((string) $r)) === 'dosen');

        $isDosenType = $karyawan && str_contains(strtolower((string) ($karyawan->type ?? '')), 'dosen');

        return ($isDosenRole || $isDosenType) ? 24 : 40;
    }

    public static function getWeeklyAndTodaySummary(User $user, ?Karyawan $karyawan): array
    {
        $targetJam = self::getTargetJamMingguan($user, $karyawan);
        $todayDate = Carbon::now()->toDateString();

        $defaultToday = [
            'tanggal' => Carbon::now()->translatedFormat('l, d M Y'),
            'has_masuk' => false,
            'has_keluar' => false,
            'jam_masuk' => null,
            'jam_keluar' => null,
            'can_tap_masuk' => false,
            'can_tap_keluar' => false,
            'is_complete' => false,
        ];

        $emptyWeekly = [
            'periode_label' => Carbon::now()->startOfWeek(Carbon::MONDAY)->translatedFormat('d M')
                . ' - ' . Carbon::now()->endOfWeek(Carbon::SUNDAY)->translatedFormat('d M Y'),
            'total_menit' => 0,
            'format_jam_kerja' => '0 Jam 0 Menit',
            'target_jam' => $targetJam,
            'persentase_capaian' => 0,
            'rincian_harian' => [],
        ];

        if (!$karyawan || empty($karyawan->user_id) || !Schema::hasTable('absensis')) {
            return [
                'weekly' => $emptyWeekly,
                'today' => $defaultToday,
            ];
        }

        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY);

        $logs = Absensi::where('datauser_id', $karyawan->user_id)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->get();

        $totalMenitKerja = 0;
        $rincianHarian = [];

        $todayMasukTime = null;
        $todayKeluarTime = null;

        // Kelompokkan per tanggal agar setiap hari selalu memakai tap Masuk terpagi & tap Keluar termalam
        $logsHarian = $logs->groupBy(fn ($absen) => Carbon::parse($absen->created_at)->format('Y-m-d'))
            ->sortKeys();

        foreach ($logsHarian as $tglAbsen => $tapHarian) {
            $mapped = $tapHarian->map(function ($absen) use ($tglAbsen) {
                $clockStr = !empty($absen->waktu_tap)
                    ? Carbon::parse($absen->waktu_tap)->format('H:i:s')
                    : Carbon::parse($absen->created_at)->format('H:i:s');

                return (object) [
                    'datetime'   => Carbon::parse($tglAbsen . ' ' . $clockStr),
                    'clock'      => $clockStr,
                    'type_lower' => strtolower(trim((string) $absen->type_absen)),
                ];
            })->sortBy('datetime')->values();

            $tapMasuk = $mapped->first(fn ($t) => in_array($t->type_lower, ['masuk', 'in'], true));
            $tapKeluar = $mapped->last(fn ($t) => in_array($t->type_lower, ['keluar', 'out'], true));

            if ($tglAbsen === $todayDate) {
                $todayMasukTime = $tapMasuk?->clock;
                $todayKeluarTime = $tapKeluar?->clock;
            }

            if ($tapMasuk && $tapKeluar && $tapKeluar->datetime->greaterThan($tapMasuk->datetime)) {
                $selisihMenit = $tapMasuk->datetime->diffInMinutes($tapKeluar->datetime);
                $totalMenitKerja += $selisihMenit;

                $durasiJam = (int) floor($selisihMenit / 60);
                $durasiMenit = $selisihMenit % 60;

                $rincianHarian[] = [
                    'tanggal' => Carbon::parse($tglAbsen)->translatedFormat('d M Y (l)'),
                    'masuk'   => $tapMasuk->clock,
                    'keluar'  => $tapKeluar->clock,
                    'durasi'  => "{$durasiJam}j {$durasiMenit}m",
                ];
            }
        }

        $totalJam = (int) floor($totalMenitKerja / 60);
        $sisaMenit = $totalMenitKerja % 60;
        $targetMenit = $targetJam * 60;
        $persentase = $targetMenit > 0
            ? min(100, (int) round(($totalMenitKerja / $targetMenit) * 100))
            : 0;

        $hasMasuk = $todayMasukTime !== null;
        $hasKeluar = $todayKeluarTime !== null;

        return [
            'weekly' => [
                'periode_label' => $startOfWeek->translatedFormat('d M') . ' - ' . $endOfWeek->translatedFormat('d M Y'),
                'total_menit' => $totalMenitKerja,
                'format_jam_kerja' => "{$totalJam} Jam {$sisaMenit} Menit",
                'target_jam' => $targetJam,
                'persentase_capaian' => $persentase,
                'rincian_harian' => $rincianHarian,
            ],
            'today' => [
                'tanggal' => Carbon::now()->translatedFormat('l, d M Y'),
                'has_masuk' => $hasMasuk,
                'has_keluar' => $hasKeluar,
                'jam_masuk' => $todayMasukTime,
                'jam_keluar' => $todayKeluarTime,
                'can_tap_masuk' => true,
                'can_tap_keluar' => true,
                'is_complete' => $hasMasuk && $hasKeluar,
            ],
        ];
    }

    public static function getDashboardData(?User $user): array
    {
        if (!$user || !self::canUseDashboardAbsensi($user)) {
            return ['enabled' => false];
        }

        $karyawan = self::resolveKaryawan($user);
        $summary = self::getWeeklyAndTodaySummary($user, $karyawan);

        return [
            'enabled' => true,
            'has_karyawan' => (bool) ($karyawan && !empty($karyawan->user_id)),
            'karyawan' => $karyawan,
            'campus' => [
                'name' => config('kepegawaian.absensi.campus_name', 'Universitas Cipta Wacana (CWCU)'),
                'maps_url' => config('kepegawaian.absensi.maps_url', 'https://maps.app.goo.gl/JWE2za3YVhLSn2Rq7'),
                'latitude' => (float) config('kepegawaian.absensi.campus_latitude', -8.0228469),
                'longitude' => (float) config('kepegawaian.absensi.campus_longitude', 112.6244538),
                'max_radius_meters' => (int) config('kepegawaian.absensi.max_radius_meters', 150),
            ],
            'weekly' => $summary['weekly'],
            'today' => $summary['today'],
        ];
    }
}
