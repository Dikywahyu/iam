<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Encryption\Encrypter;
use App\Models\Kepegawaian\Absensi;
use App\Models\Kepegawaian\Cuti;
use App\Models\Kepegawaian\Karyawan; 
use App\Models\Kepegawaian\KaryawanKeluarga;
use App\Models\Kepegawaian\KaryawanPendidikan;
use App\Models\Kepegawaian\KaryawanJabatanFungsional;
use App\Models\Kepegawaian\Perizinan;
use App\Services\Kepegawaian\CutiIzinService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KaryawanController extends Controller
{
    /**
     * Helper terpusat untuk mengambil data absensi (1 Query untuk semua karyawan)
     * serta menghitung jumlah hari kerja dalam rentang tanggal.
     */
    private function getAbsensiMeta($userIds, $startDate, $endDate)
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end   = Carbon::parse($endDate)->endOfDay();

        // Hitung total hari kerja (Senin - Jumat) dalam rentang tanggal
        $periode = CarbonPeriod::create($start, $end);
        $hariKerja = 0;
        foreach ($periode as $tgl) {
            if (!$tgl->isWeekend()) {
                $hariKerja++;
            }
        }
        $hariKerja = max($hariKerja, 1);

        $logsByUser = collect();
        if ($userIds->isNotEmpty()) {
            $logsByUser = Absensi::whereIn('datauser_id', $userIds)
                ->whereBetween('created_at', [$start, $end])
                ->orderBy('created_at', 'asc')
                ->orderBy('waktu_tap', 'asc')
                ->get()
                ->groupBy('datauser_id');
        }

        return [
            'hari_kerja'   => $hariKerja,
            'logs_by_user' => $logsByUser,
        ];
    }

    /**
     * Helper menentukan target jam mingguan & total target menit berdasarkan tipe karyawan.
     * - Dosen Tetap / Dosen: 24 jam/minggu (4.8 jam atau 288 menit per hari kerja)
     * - Tendik / lainnya: 40 jam/minggu (8 jam atau 480 menit per hari kerja)
     */
    private function getTargetJamByType($type, $hariKerja)
    {
        $tipeLower = strtolower(trim((string)$type));
        $isDosen   = str_contains($tipeLower, 'dosen'); // Menangkap 'Dosen tetap', 'Dosen LB', dll.

        $targetJamMingguan = $isDosen ? 24 : 40;
        $menitPerHari      = ($targetJamMingguan * 60) / 5; // 288 menit untuk Dosen, 480 menit untuk Tendik
        $targetMenit       = round($hariKerja * $menitPerHari);
        $targetJamPeriode  = round($targetMenit / 60, 1);

        return [
            'target_jam_mingguan' => $targetJamMingguan,
            'target_jam_periode'  => $targetJamPeriode,
            'target_menit'        => max($targetMenit, 1),
        ];
    }

    /**
     * Helper menghitung durasi kerja & persentase kehadiran + rincian log harian.
     */
    private function hitungRekapDariLogs($userLogs, $hariKerja, $employeeType = null)
    {
        $targetInfo  = $this->getTargetJamByType($employeeType, $hariKerja);
        $targetMenit = $targetInfo['target_menit'];

        if (!$userLogs || $userLogs->isEmpty()) {
            return [
                'hari_hadir'          => 0,
                'hari_kerja'          => $hariKerja,
                'target_jam_mingguan' => $targetInfo['target_jam_mingguan'],
                'target_jam_periode'  => $targetInfo['target_jam_periode'],
                'total_menit'         => 0,
                'format_jam_kerja'    => '0 Jam 0 Menit',
                'persentase_hadir'    => 0,
                'rincian'             => [],
            ];
        }

        // Kelompokkan tap per tanggal berdasarkan created_at (YYYY-MM-DD)
        $logsHarian = $userLogs->groupBy(function ($item) {
            return Carbon::parse($item->created_at)->toDateString();
        });

        $totalMenitKerja = 0;
        $jumlahHariHadir = $logsHarian->count();
        $rincianHarian   = [];

        foreach ($logsHarian as $tanggal => $tapHarian) {
            $mappedTaps = $tapHarian->map(function ($t) use ($tanggal) {
                $jamOnly = !empty($t->waktu_tap)
                    ? Carbon::parse($t->waktu_tap)->format('H:i:s')
                    : Carbon::parse($t->created_at)->format('H:i:s');

                return (object) [
                    'datetime'   => Carbon::parse($tanggal . ' ' . $jamOnly),
                    'jam'        => $jamOnly,
                    'type_absen' => trim((string)($t->type_absen ?? '-')),
                    'status_tab' => $t->status_tab ?? '-',
                ];
            })->sortBy('datetime')->values();

            $semuaTap = $mappedTaps->map(fn($t) => [
                'jam'        => $t->jam,
                'type_absen' => $t->type_absen,
                'status_tab' => $t->status_tab,
            ])->toArray();

            $menitHariIni = 0;
            $jamMasukStr  = '-';
            $jamKeluarStr = '-';
            $keterangan   = 'Valid';

            $tapMasuk  = $mappedTaps->first(fn($t) => strcasecmp($t->type_absen, 'Masuk') === 0 || strcasecmp($t->type_absen, 'IN') === 0)
                         ?? $mappedTaps->first();
            $tapKeluar = $mappedTaps->last(fn($t) => strcasecmp($t->type_absen, 'Keluar') === 0 || strcasecmp($t->type_absen, 'OUT') === 0);

            if (!$tapKeluar && $mappedTaps->count() >= 2) {
                $tapKeluar = $mappedTaps->last();
            }

            if ($tapMasuk) {
                $jamMasukStr = $tapMasuk->jam . ' (' . $tapMasuk->type_absen . ')';
            }

            if ($tapKeluar && $tapMasuk && $tapKeluar->datetime->gt($tapMasuk->datetime)) {
                $jamKeluarStr = $tapKeluar->jam . ' (' . $tapKeluar->type_absen . ')';
                $menitHariIni = $tapMasuk->datetime->diffInMinutes($tapKeluar->datetime);
                $totalMenitKerja += $menitHariIni;
            } else {
                $jamKeluarStr = $tapKeluar ? ($tapKeluar->jam . ' (' . $tapKeluar->type_absen . ')') : '-';
                $keterangan   = $mappedTaps->count() < 2
                    ? 'Hanya 1x tap (belum ada tap Keluar)'
                    : 'Tidak ada pasangan tap Keluar setelah tap Masuk';
            }

            $jHari = floor($menitHariIni / 60);
            $mHari = $menitHariIni % 60;

            $rincianHarian[] = [
                'tanggal'     => Carbon::parse($tanggal)->translatedFormat('d M Y (l)'),
                'tanggal_raw' => $tanggal,
                'jumlah_tap'  => $mappedTaps->count(),
                'tap_masuk'   => $jamMasukStr,
                'tap_keluar'  => $jamKeluarStr,
                'durasi'      => "{$jHari} Jam {$mHari} Menit",
                'menit'       => $menitHariIni,
                'keterangan'  => $keterangan,
                'semua_tap'   => $semuaTap,
            ];
        }

        $jam        = floor($totalMenitKerja / 60);
        $menit      = $totalMenitKerja % 60;
        $persentase = $targetMenit > 0 ? round(($totalMenitKerja / $targetMenit) * 100, 1) : 0;

        return [
            'hari_hadir'          => $jumlahHariHadir,
            'hari_kerja'          => $hariKerja,
            'target_jam_mingguan' => $targetInfo['target_jam_mingguan'],
            'target_jam_periode'  => $targetInfo['target_jam_periode'],
            'total_menit'         => $totalMenitKerja,
            'format_jam_kerja'    => "{$jam} Jam {$menit} Menit",
            'persentase_hadir'    => $persentase,
            'rincian'             => $rincianHarian,
        ];
    }

    /**
     * Menampilkan halaman index / view utama karyawan beserta opsi filter dinamis.
     */
    public function index()
    {
        $listPendidikan = KaryawanPendidikan::select('jenjang')
            ->whereNotNull('jenjang')
            ->where('jenjang', '!=', '')
            ->distinct()
            ->orderBy('jenjang')
            ->pluck('jenjang');

        $listJabfung = DB::table('jabatan_fungsional')
            ->orderBy('id')
            ->get();

        return view('kepegawaian.karyawan.index', compact('listPendidikan', 'listJabfung'));
    }

    /**
     * Helper terpusat untuk menerapkan seluruh filter pada Query Builder Karyawan.
     * Digunakan seragam oleh getStatistik, getData, dan exportExcel.
     */
    private function applyFilters($query, Request $request)
    {
        // 1. Filter Tipe Karyawan
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // 2. Filter Gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // 3. Filter Status Pernikahan
        if ($request->filled('status_nikah')) {
            $query->where('status_nikah', $request->status_nikah);
        }

        // 4. Filter Status Pegawai
        if ($request->filled('status_pegawai')) {
            $query->where('status_pegawai', $request->status_pegawai);
        }

        // 5. Filter Homebase
        if ($request->filled('homebase')) {
            $query->where('homebase', $request->homebase);
        }

        // 6. Filter Pendidikan
        if ($request->filled('pendidikan')) {
            $query->whereHas('pendidikans', function ($q) use ($request) {
                $q->where('jenjang', $request->pendidikan);
            });
        }

        // 7. Filter Jabatan Fungsional (Aktif)
        if ($request->filled('jabfung')) {
            if ($request->jabfung === 'none') {
                $query->whereDoesntHave('riwayatJabatanFungsional', function ($q) {
                    $q->where('is_aktif', true);
                });
            } else {
                $query->whereHas('riwayatJabatanFungsional', function ($q) use ($request) {
                    $q->where('is_aktif', true)
                      ->whereHas('jabatanFungsional', function ($q2) use ($request) {
                          $q2->where('kode', $request->jabfung)
                             ->orWhere('id', $request->jabfung);
                      });
                });
            }
        }

        // 8. Filter Jumlah Anak
        if ($request->filled('jumlah_anak')) {
            $val = $request->jumlah_anak;
            if ($val === '0') {
                $query->whereDoesntHave('keluargas', function ($q) {
                    $q->whereRaw('LOWER(hubungan) = ?', ['anak']);
                });
            } elseif ($val === '1') {
                $query->whereHas('keluargas', function ($q) {
                    $q->whereRaw('LOWER(hubungan) = ?', ['anak']);
                }, '=', 1);
            } elseif ($val === '2') {
                $query->whereHas('keluargas', function ($q) {
                    $q->whereRaw('LOWER(hubungan) = ?', ['anak']);
                }, '=', 2);
            } elseif ($val === '3+') {
                $query->whereHas('keluargas', function ($q) {
                    $q->whereRaw('LOWER(hubungan) = ?', ['anak']);
                }, '>=', 3);
            }
        }

        return $query;
    }

    /**
     * Mengambil data statistik yang merespons terhadap filter aktif.
     */
    public function getStatistik(Request $request)
    {
        $baseQuery = $this->applyFilters(Karyawan::query(), $request);
        
        $filteredIds = (clone $baseQuery)->pluck('id');
        $totalKaryawan = $filteredIds->count();

        // 1. Sebaran Gender
        $gender = (clone $baseQuery)->select('gender', DB::raw('count(*) as total'))
            ->groupBy('gender')->pluck('total', 'gender');
    
        // 2. Sebaran Status Pernikahan
        $nikah = (clone $baseQuery)->whereNotNull('status_nikah')
            ->where('status_nikah', '!=', '')
            ->select('status_nikah', DB::raw('count(*) as total'))
            ->groupBy('status_nikah')->pluck('total', 'status_nikah');
    
        // 3. Sebaran Pendidikan
        $pendidikan = KaryawanPendidikan::whereIn('karyawan_id', $filteredIds)
            ->select('jenjang', DB::raw('count(*) as total'))
            ->groupBy('jenjang')->pluck('total', 'jenjang');
    
        // 4. Sebaran Jabatan Fungsional Aktif
        $jabfung = KaryawanJabatanFungsional::whereIn('karyawan_id', $filteredIds)
            ->where('is_aktif', true)
            ->join('jabatan_fungsional', 'karyawan_jabatan_fungsional.jabatan_fungsional_id', '=', 'jabatan_fungsional.id')
            ->select('jabatan_fungsional.kode', DB::raw('count(*) as total'))
            ->groupBy('jabatan_fungsional.kode')
            ->pluck('total', 'kode');
    
        // 5. Sebaran Kepemilikan Anak
        $anakPerKaryawan = KaryawanKeluarga::whereIn('karyawan_id', $filteredIds)
            ->whereRaw('LOWER(hubungan) = ?', ['anak'])
            ->select('karyawan_id', DB::raw('count(*) as jumlah_anak'))
            ->groupBy('karyawan_id')
            ->get();
        
        $punyaAnak = $anakPerKaryawan->count();
        $belumPunya = max(0, $totalKaryawan - $punyaAnak);
    
        $anakGroup = [
            '0 Anak'  => $belumPunya,
            '1 Anak'  => $anakPerKaryawan->where('jumlah_anak', 1)->count(),
            '2 Anak'  => $anakPerKaryawan->where('jumlah_anak', 2)->count(),
            '3+ Anak' => $anakPerKaryawan->where('jumlah_anak', '>=', 3)->count(),
        ];

        // 6. Evaluasi Pengambilan Cuti & Izin (Bulanan & Jenis) Tahun Berjalan
        $evalYear = (int) $request->input('eval_year', date('Y'));
        $filteredUserIds = (clone $baseQuery)->pluck('user_id')->filter()->unique()->values();

        $cutiBulananKali = array_fill(1, 12, 0);
        $cutiBulananHari = array_fill(1, 12, 0);
        $izinBulananKali = array_fill(1, 12, 0);
        $cutiJenisCounts = [];
        $izinJenisCounts = [];

        if ($filteredUserIds->isNotEmpty()) {
            $cutisEval = Cuti::whereIn('user_id', $filteredUserIds)
                ->whereYear('tanggal_mulai', $evalYear)
                ->whereIn('status', ['Pending', 'Disetujui'])
                ->get();

            foreach ($cutisEval as $c) {
                $m = (int) Carbon::parse($c->tanggal_mulai)->format('n');
                $cutiBulananKali[$m] = ($cutiBulananKali[$m] ?? 0) + 1;
                $cutiBulananHari[$m] = ($cutiBulananHari[$m] ?? 0) + (int) $c->jumlah_hari;
                $jenis = $c->jenis_cuti ?: 'Lainnya';
                $cutiJenisCounts[$jenis] = ($cutiJenisCounts[$jenis] ?? 0) + 1;
            }

            $izinsEval = Perizinan::whereIn('user_id', $filteredUserIds)
                ->whereYear('tanggal_izin', $evalYear)
                ->whereIn('status', ['Pending', 'Disetujui'])
                ->get();

            foreach ($izinsEval as $iz) {
                $m = (int) Carbon::parse($iz->tanggal_izin)->format('n');
                $izinBulananKali[$m] = ($izinBulananKali[$m] ?? 0) + 1;
                $jenis = $iz->jenis_izin ?: 'Lainnya';
                $izinJenisCounts[$jenis] = ($izinJenisCounts[$jenis] ?? 0) + 1;
            }
        }

        $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        arsort($cutiJenisCounts);
        arsort($izinJenisCounts);

        $komposisiJenisLabels = [];
        $komposisiJenisData = [];
        foreach ($cutiJenisCounts as $label => $cnt) {
            $komposisiJenisLabels[] = "[Cuti] {$label}";
            $komposisiJenisData[] = $cnt;
        }
        foreach ($izinJenisCounts as $label => $cnt) {
            $komposisiJenisLabels[] = "[Izin] {$label}";
            $komposisiJenisData[] = $cnt;
        }
    
        return response()->json([
            'total_pegawai' => $totalKaryawan,
            'gender' => [
                'labels' => ['Laki-laki', 'Perempuan'],
                'data'   => [$gender['L'] ?? 0, $gender['P'] ?? 0]
            ],
            'nikah' => [
                'labels' => array_keys($nikah->toArray()),
                'data'   => array_values($nikah->toArray())
            ],
            'pendidikan' => [
                'labels' => array_keys($pendidikan->toArray()),
                'data'   => array_values($pendidikan->toArray())
            ],
            'jabfung' => [
                'labels' => array_keys($jabfung->toArray()),
                'data'   => array_values($jabfung->toArray())
            ],
            'anak' => [
                'labels' => array_keys($anakGroup),
                'data'   => array_values($anakGroup)
            ],
            'cuti_izin_evaluasi' => [
                'tahun'             => $evalYear,
                'bulan_labels'      => $bulanLabels,
                'cuti_bulanan_kali' => array_values($cutiBulananKali),
                'cuti_bulanan_hari' => array_values($cutiBulananHari),
                'izin_bulanan_kali' => array_values($izinBulananKali),
                'jenis_labels'      => $komposisiJenisLabels,
                'jenis_data'        => $komposisiJenisData,
                'total_cuti_kali'   => array_sum($cutiBulananKali),
                'total_cuti_hari'   => array_sum($cutiBulananHari),
                'total_izin_kali'   => array_sum($izinBulananKali),
            ]
        ]);
    }

    /**
     * Mengambil data karyawan untuk DataTables (AJAX) beserta rekap kehadiran & jam kerja.
     */
    public function getData(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfWeek()->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->endOfWeek()->toDateString());

        $query = Karyawan::with(['unitKerja', 'pendidikans', 'riwayatJabatanFungsional.jabatanFungsional', 'user']);
        $karyawans = $this->applyFilters($query, $request)->get();

        // Ambil seluruh user_id karyawan hasil filter untuk di-query ke absensis dalam 1x panggilan
        $userIds = $karyawans->pluck('user_id')->filter()->unique()->values();
        $absensiMeta = $this->getAbsensiMeta($userIds, $startDate, $endDate);

        // Rekap Izin & Cuti pada rentang tanggal terpilih (Status Disetujui)
        $izinByUser = collect();
        $cutiByUser = collect();
        if ($userIds->isNotEmpty()) {
            $izinByUser = Perizinan::whereIn('user_id', $userIds)
                ->whereBetween('tanggal_izin', [$startDate, $endDate])
                ->whereRaw('LOWER(status) = ?', ['disetujui'])
                ->get()
                ->groupBy('user_id');

            $cutiByUser = Cuti::whereIn('user_id', $userIds)
                ->whereDate('tanggal_mulai', '<=', $endDate)
                ->whereDate('tanggal_selesai', '>=', $startDate)
                ->whereRaw('LOWER(status) = ?', ['disetujui'])
                ->get()
                ->groupBy('user_id');
        }
        $cutiIzinMap = CutiIzinService::getBatchEmployeeSummaries($userIds);

        $data = $karyawans->map(function ($emp) use ($absensiMeta, $cutiIzinMap) {
            $arr = $emp->toArray();
            $userLogs = $absensiMeta['logs_by_user']->get($emp->user_id);

            $arr['rekap_kehadiran'] = $this->hitungRekapDariLogs(
                $userLogs,
                $absensiMeta['hari_kerja'], 
                $emp->type
            );
            $arr['rekap_cuti_izin'] = $cutiIzinMap[$emp->user_id] ?? CutiIzinService::getEmployeeSummary((string) ($emp->user_id ?? '__NONE__'));
            return $arr;
        });

        return response()->json(['data' => $data]);
    }

    /**
     * Export Excel (.xls / Excel Compatible) menggunakan response()->make()
     * agar kompatibel penuh dengan Nginx/LiteSpeed (menghindari ERR_INVALID_RESPONSE).
     */
    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfWeek()->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->endOfWeek()->toDateString());

        $query = Karyawan::with(['unitKerja']);
        $karyawans = $this->applyFilters($query, $request)->get();

        $userIds = $karyawans->pluck('user_id')->filter()->unique()->values();
        $absensiMeta = $this->getAbsensiMeta($userIds, $startDate, $endDate);

        // Rekap Izin & Cuti pada rentang tanggal terpilih (Status Disetujui)
        $izinByUser = collect();
        $cutiByUser = collect();
        if ($userIds->isNotEmpty()) {
            $izinByUser = Perizinan::whereIn('user_id', $userIds)
                ->whereBetween('tanggal_izin', [$startDate, $endDate])
                ->whereRaw('LOWER(status) = ?', ['disetujui'])
                ->get()
                ->groupBy('user_id');

            $cutiByUser = Cuti::whereIn('user_id', $userIds)
                ->whereDate('tanggal_mulai', '<=', $endDate)
                ->whereDate('tanggal_selesai', '>=', $startDate)
                ->whereRaw('LOWER(status) = ?', ['disetujui'])
                ->get()
                ->groupBy('user_id');
        }

        $filename = "Rekap_Karyawan_Kehadiran_{$startDate}_sd_{$endDate}.xls";

        // Tampung output ke dalam buffer string agar Content-Length valid
        ob_start();
        ?>
        <html xmlns:o="urn:schemas-microsoft-com:office:office"
              xmlns:x="urn:schemas-microsoft-com:office:excel"
              xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        </head>
        <body>
            <h3>Laporan Data Karyawan &amp; Kehadiran</h3>
            <p>Periode Jam Kerja: <b><?= htmlspecialchars($startDate) ?></b> s/d <b><?= htmlspecialchars($endDate) ?></b></p>
            <table border="1" cellpadding="5" cellspacing="0">
                <thead>
                    <tr style="background-color:#1E3A5F; color:#FFFFFF; font-weight:bold;">
                        <th>No</th>
                        <th>User ID</th>
                        <th>ID User (Sistem Lama)</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Tipe Karyawan</th>
                        <th>Homebase</th>
                        <th>Status Pegawai</th>
                        <th>Unit Kerja</th>
                        <th>Jabatan</th>
                        <th>Hari Hadir</th>
                        <th>Target Jam</th>
                        <th>Total Jam Kerja</th>
                        <th>Persentase Kehadiran (%)</th>
                        <th>Jumlah Izin (Disetujui)</th>
                        <th>Jumlah Cuti (Disetujui)</th>
                        <th>Total Hari Cuti (Disetujui)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($karyawans as $idx => $emp): ?>
                        <?php
                            $userLogs = $absensiMeta['logs_by_user']->get($emp->user_id);
                            $hadir    = $this->hitungRekapDariLogs(
                                $userLogs,
                                $absensiMeta['hari_kerja'],
                                $emp->type
                            );
                            $nama = trim($emp->first_name . ' ' . ($emp->last_name ?? ''));
                            $unit = $emp->unitKerja->nama_unit ?? '-';

                            $izinCount = ($izinByUser->get($emp->user_id) ?? collect())->count();
                            $cutiItems = $cutiByUser->get($emp->user_id) ?? collect();
                            $cutiCount = $cutiItems->count();
                            $cutiHari  = 0;
                            $rangeStart = Carbon::parse($startDate)->startOfDay();
                            $rangeEnd   = Carbon::parse($endDate)->startOfDay();
                            foreach ($cutiItems as $c) {
                                $cStart = Carbon::parse($c->tanggal_mulai)->startOfDay();
                                $cEnd   = Carbon::parse($c->tanggal_selesai)->startOfDay();
                                $effStart = $cStart->gt($rangeStart) ? $cStart : $rangeStart;
                                $effEnd   = $cEnd->lt($rangeEnd) ? $cEnd : $rangeEnd;
                                if ($effEnd->gte($effStart)) {
                                    $cutiHari += $effStart->diffInDays($effEnd) + 1;
                                }
                            }
                        ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td style="mso-number-format:'\@';"><?= htmlspecialchars($emp->user_id ?? '-') ?></td>
                            <td style="mso-number-format:'\@';"><?= htmlspecialchars($emp->id_user ?? '-') ?></td>
                            <td><?= htmlspecialchars($nama) ?></td>
                            <td><?= htmlspecialchars($emp->email ?? '-') ?></td>
                            <td><?= htmlspecialchars($emp->type ?? '-') ?></td>
                            <td><?= htmlspecialchars($emp->homebase ?? '-') ?></td>
                            <td><?= htmlspecialchars($emp->status_pegawai ?? '-') ?></td>
                            <td><?= htmlspecialchars($unit) ?></td>
                            <td><?= htmlspecialchars($emp->jabatan ?? '-') ?></td>
                            <td><?= $hadir['hari_hadir'] ?> / <?= $hadir['hari_kerja'] ?> Hari</td>
                            <td><?= $hadir['target_jam_periode'] ?> Jam (<?= $hadir['target_jam_mingguan'] ?> Jam/Mgg)</td>
                            <td><?= htmlspecialchars($hadir['format_jam_kerja']) ?></td>
                            <td><?= $hadir['persentase_hadir'] ?>%</td>
                            <td><?= $izinCount ?>x</td>
                            <td><?= $cutiCount ?>x</td>
                            <td><?= $cutiHari ?> Hari</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </body>
        </html>
        <?php
        $content = ob_get_clean();

        return response($content, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length'      => strlen($content),
            'Cache-Control'       => 'no-store, no-cache, must-revalidate',
            'Pragma'              => 'no-cache',
        ]);
    }

    public function unlinkUser($id)
    {
        $karyawan = Karyawan::find($id);

        if (!$karyawan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data karyawan tidak ditemukan.'
            ], 404);
        }

        if (empty($karyawan->user_id_login)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Karyawan ini belum tertaut dengan akun user manapun.'
            ], 400);
        }

        $karyawan->update([
            'user_id_login' => null
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Tautan akun user berhasil dibatalkan. Karyawan kini dapat menautkan email/akun baru.'
        ]);
    }

    public function getDetailRelasi($id)
    {
        $karyawan = Karyawan::with([
            'pendidikans',
            'keluargas',
            'riwayatJabatanFungsional.jabatanFungsional',
            'programStudi'
        ])->find($id);

        if (!$karyawan) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
        }

        $cutis = $karyawan->user_id
            ? Cuti::where('user_id', $karyawan->user_id)->latest()->get()->map(function ($c) {
                $c->tanggal_format = date('d-m-Y', strtotime($c->tanggal_mulai)) . ' s/d ' . date('d-m-Y', strtotime($c->tanggal_selesai));
                return $c;
            })
            : collect();

        $perizinans = $karyawan->user_id
            ? Perizinan::where('user_id', $karyawan->user_id)->latest()->get()->map(function ($p) {
                $p->tanggal_format = date('d-m-Y', strtotime($p->tanggal_izin));
                $p->jam_format = ($p->jam_mulai && $p->jam_selesai) ? "{$p->jam_mulai} - {$p->jam_selesai}" : '-';
                return $p;
            })
            : collect();

        $cutiIzinSummary = $karyawan->user_id
            ? CutiIzinService::getEmployeeSummary($karyawan->user_id)
            : null;

        return response()->json([
            'status'            => 'success',
            'pendidikan'        => $karyawan->pendidikans,
            'keluarga'          => $karyawan->keluargas,
            'jabfung'           => $karyawan->riwayatJabatanFungsional,
            'prodi'             => $karyawan->programStudi,
            'cutis'             => $cutis,
            'perizinans'        => $perizinans,
            'cuti_izin_summary' => $cutiIzinSummary,
        ]);
    }

    /**
     * Menyimpan atau memperbarui data karyawan secara manual via AJAX Form.
     */
    public function storeOrUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'       => 'required|string|max:255',
            'first_name'    => 'required|string|max:255',
            'email'         => 'nullable|email|max:255',
            'unit_kerja_id' => 'nullable|exists:unit_kerjas,id', 
            'jabatan'       => 'nullable|string|max:255',
            'status_pegawai'=> 'required|in:dosen lb,magang,prakaryawan,kontrak,tetap,non aktif',
            'homebase'      => 'nullable|in:internal,external',
            'nidn'          => 'nullable|string|max:20',
            'nuptk'         => 'nullable|string|max:20', 
            'nip_mesin'     => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $karyawan = Karyawan::updateOrCreate(
            ['user_id' => $request->user_id],
            [
                'id_user'       => $request->id_user,
                'first_name'    => $request->first_name,
                'last_name'     => $request->last_name,
                'gender'        => $request->gender,
                'tempat_lahir'  => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat'        => $request->alamat,
                'tanggal_masuk' => $request->tanggal_masuk,
                'status_nikah'  => $request->status_nikah,
                'phone'         => $request->phone,
                'email'         => $request->email,
                'nip_mesin'     => trim((string) $request->input('nip_mesin')) ?: null,
                'unit_kerja_id' => $request->unit_kerja_id, 
                'jabatan'       => $request->jabatan,         
                'status_pegawai'=> $request->status_pegawai,
                'homebase'      => $request->homebase ?? 'internal',
                'nidn'          => $request->nidn,
                'nuptk'         => $request->nuptk, 
            ]
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Data karyawan berhasil disimpan!',
            'data'    => $karyawan
        ]);
    }

    /**
     * Memperbarui atribut spesifik karyawan secara cepat (Inline AJAX).
     */
    public function updateField(Request $request, $id)
    {
        $karyawan = Karyawan::find($id);

        if (!$karyawan) {
            return response()->json(['status' => 'error', 'message' => 'Data karyawan tidak ditemukan.'], 404);
        }

        $field = $request->input('field');
        $value = $request->input('value');

        $allowedFields = ['type', 'homebase', 'status_pegawai'];
        if (!in_array($field, $allowedFields)) {
            return response()->json(['status' => 'error', 'message' => 'Kolom tidak diizinkan.'], 400);
        }

        $karyawan->update([
            $field => $value
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil diperbarui!'
        ]);
    }

    /**
     * Menghapus data karyawan via AJAX.
     */
    public function destroy($id)
    {
        $karyawan = Karyawan::find($id);

        if (!$karyawan) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data karyawan tidak ditemukan.'
            ], 404);
        }

        $karyawan->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data karyawan berhasil dihapus!'
        ]);
    }

    /**
     * Menarik dan menyinkronkan data karyawan dari API sistem lama via AJAX.
     */
    public function syncKaryawan()
    {
        $apiUrl = 'https://sso.cwcu.ac.id/api/v1/karyawan';
        $apiKey = 'KUNCI_RAHASIA_ANDA_DISINI';

        $response = Http::withHeaders([
            'X-API-KEY' => $apiKey
        ])->get($apiUrl);

        if (!$response->successful()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal terhubung ke API sistem lama.'
            ], 500);
        }

        $result = $response->json();
        
        if (!isset($result['data']) || empty($result['data'])) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Tidak ada data karyawan untuk disinkronkan.'
            ]);
        }

        $rawKey = env('CUSTOM_API_KEY');
        if (str_starts_with($rawKey, 'base64:')) {
            $rawKey = base64_decode(substr($rawKey, 7));
        }
        $encrypter = new Encrypter($rawKey, 'AES-256-CBC');

        $jumlahDisinkronkan = 0;

        foreach ($result['data'] as $item) {
            try {
                $decryptedString = $encrypter->decryptString($item['encrypted_data']);
                $dataKaryawan = json_decode($decryptedString, true);

                if (isset($dataKaryawan['user_id'])) {
                    Karyawan::updateOrCreate(
                        ['user_id' => $dataKaryawan['user_id']],
                        [
                            'id_user'       => $dataKaryawan['id_user'] ?? null,
                            'first_name'    => $dataKaryawan['first_name'] ?? '',
                            'last_name'     => $dataKaryawan['last_name'] ?? null,
                            'gender'        => $dataKaryawan['gender'] ?? null,
                            'tempat_lahir'  => $dataKaryawan['tempat_lahir'] ?? null,
                            'tanggal_lahir' => $dataKaryawan['tanggal_lahir'] ?? null,
                            'alamat'        => $dataKaryawan['alamat'] ?? null,
                            'tanggal_masuk' => $dataKaryawan['tanggal_masuk'] ?? null,
                            'status_nikah'  => $dataKaryawan['status_nikah'] ?? null,
                            'phone'         => $dataKaryawan['phone'] ?? null,
                            'email'         => $dataKaryawan['email'] ?? null,
                            'unit_kerja_id' => $dataKaryawan['unit_kerja_id'] ?? null, 
                            'cabang'        => $dataKaryawan['cabang'] ?? null,
                        ]
                    );
                    $jumlahDisinkronkan++;
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => "Sinkronisasi berhasil! Sebanyak {$jumlahDisinkronkan} data karyawan diperbarui."
        ]);
    }

    public function updateNipMesin(Request $request, $id)
    {
        $karyawan = Karyawan::find($id);
        if (!$karyawan) {
            return response()->json(['status' => 'error', 'message' => 'Data karyawan tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'nip_mesin' => 'nullable|string|max:50',
        ]);

        $karyawan->update([
            'nip_mesin' => trim((string) ($validated['nip_mesin'] ?? '')) ?: null,
        ]);

        return response()->json([
            'status'    => 'success',
            'message'   => "NIP Mesin untuk {$karyawan->first_name} berhasil diperbarui.",
            'nip_mesin' => $karyawan->nip_mesin,
        ]);
    }
}