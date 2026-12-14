@extends('layouts.app')

@section('title', 'Executive Dashboard Program Kerja Rektor')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" />
<style>
    table.dataTable.dtr-column > tbody > tr > td.dtr-control,
    table.dataTable.dtr-column > tbody > tr > th.dtr-control { position: relative; cursor: pointer; text-align: center; }
    table.dataTable.dtr-column > tbody > tr > td.dtr-control:before,
    table.dataTable.dtr-column > tbody > tr > th.dtr-control:before {
        top: 50% !important; left: 50% !important; transform: translate(-50%, -50%) !important;
        height: 18px !important; width: 18px !important; line-height: 16px !important;
        border-radius: 50% !important; background-color: #5d87ff !important;
        border: 2px solid #ffffff !important; box-shadow: 0 2px 4px rgba(0,0,0,0.15) !important;
        color: #ffffff !important; content: '+' !important; font-family: monospace !important;
        font-weight: bold !important; display: block !important; position: absolute !important;
        text-indent: 0 !important; text-align: center !important;
    }
    table.dataTable.dtr-column > tbody > tr.parent > td.dtr-control:before,
    table.dataTable.dtr-column > tbody > tr.parent > th.dtr-control:before { background-color: #fa896b !important; content: '-' !important; }
    ul.dtr-details { display: inline-block !important; list-style-type: none !important; margin: 0 !important; padding: 0.5rem 1rem !important; width: 100% !important; }
    ul.dtr-details > li { border-bottom: 1px dashed #dfe5ef !important; padding: 0.5rem 0 !important; display: flex !important; justify-content: space-between !important; align-items: center !important; }
    ul.dtr-details > li:last-child { border-bottom: none !important; }
    ul.dtr-details .dtr-title { font-weight: 600 !important; color: #5a6a85 !important; min-width: 140px; }
    ul.dtr-details .dtr-data { text-align: right; }
    .dropdown-menu { z-index: 1060 !important; }
    .swal2-container { z-index: 2000 !important; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    {{-- Breadcrumb & Filter Tahun Anggaran --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h4 class="fw-semibold mb-8">Executive Dashboard Program Kerja Rektor</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Monitoring Rektorat</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-md-5 mt-3 mt-md-0">
                    <div class="d-flex justify-content-md-end gap-2">
                        <select id="filter_fiscal_year" class="form-select form-select-sm bg-white shadow-2xs" style="max-width: 150px;">
                            @for($y = date('Y') + 1; $y >= date('Y') - 4; $y--)
                                <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>Tahun {{ $y }}</option>
                            @endfor
                        </select>
                        <select id="filter_unit_kerja_id" class="form-select form-select-sm bg-white shadow-2xs" style="max-width: 240px;">
                            <option value="">Semua Unit Kerja</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Roadmap Alur Program Kerja Rektor (Modern & Detail per Tahap) --}}
    @php
        $rektorRoadmap = [
            [
                'no'      => '01',
                'phase'   => 'Perencanaan',
                'title'   => 'Master Referensi',
                'actor'   => 'Admin / LPM',
                'icon'    => 'solar:settings-bold-duotone',
                'color'   => '#64748b',
                'bg'      => 'rgba(100, 116, 139, 0.08)',
                'url'     => route('rektor.view.references'),
                'details' => [
                    'Isi status progres (Hijau/Kuning/Merah)',
                    'Atur satuan target, jenis IKU/IKT & bukti',
                    'Siapkan status verifikasi LPM, AMIA & OBE',
                ],
            ],
            [
                'no'      => '02',
                'phase'   => 'Perencanaan',
                'title'   => 'Periode Renstra',
                'actor'   => 'Rektor / LPM',
                'icon'    => 'solar:calendar-bold-duotone',
                'color'   => '#4f46e5',
                'bg'      => 'rgba(79, 70, 229, 0.08)',
                'url'     => route('rektor.view.renstra'),
                'details' => [
                    'Buat periode Renstra (misal 2025–2029)',
                    'Aktifkan 1 periode Renstra yang berjalan',
                ],
            ],
            [
                'no'      => '03',
                'phase'   => 'Perencanaan',
                'title'   => 'Pilar & IKU',
                'actor'   => 'Rektor / LPM',
                'icon'    => 'solar:layers-bold-duotone',
                'color'   => '#0284c7',
                'bg'      => 'rgba(2, 132, 199, 0.08)',
                'url'     => route('rektor.view.pillars'),
                'details' => [
                    'Susun hierarki Misi / Pilar Strategis',
                    'Turunkan ke Sasaran Strategis & IKU/IKT',
                ],
            ],
            [
                'no'      => '04',
                'phase'   => 'Perencanaan',
                'title'   => 'Program & Target Unit',
                'actor'   => 'Rektor / Pimpinan',
                'icon'    => 'solar:target-bold-duotone',
                'color'   => '#10b981',
                'bg'      => 'rgba(16, 185, 129, 0.08)',
                'url'     => route('rektor.view.programs'),
                'details' => [
                    'Buat Program Kerja & pagu anggaran RKAT',
                    'Turunkan (cascading) target ke Fakultas/Unit',
                ],
            ],
            [
                'no'      => '05',
                'phase'   => 'Pelaksanaan',
                'title'   => 'Kanban Rencana Aksi',
                'actor'   => 'Dekan / Kaprodi / Unit',
                'icon'    => 'solar:kanban-bold-duotone',
                'color'   => '#f59e0b',
                'bg'      => 'rgba(245, 158, 11, 0.09)',
                'url'     => route('rektor.view.kanban'),
                'details' => [
                    'Unit menyusun rencana aksi & jadwal kerja',
                    'Geser kartu progres (To Do → In Progress → Done)',
                ],
            ],
            [
                'no'      => '06',
                'phase'   => 'Pelaksanaan',
                'title'   => 'Realisasi & Bukti',
                'actor'   => 'PIC Unit Kerja',
                'icon'    => 'solar:upload-square-bold-duotone',
                'color'   => '#2563eb',
                'bg'      => 'rgba(37, 99, 235, 0.08)',
                'url'     => route('rektor.view.realizations'),
                'details' => [
                    'Laporkan capaian angka & serapan anggaran',
                    'Unggah dokumen bukti akreditasi (SK/Laporan)',
                ],
            ],
            [
                'no'      => '07',
                'phase'   => 'Evaluasi',
                'title'   => 'Verifikasi & Disposisi',
                'actor'   => 'LPM & Rektor',
                'icon'    => 'solar:verified-check-bold-duotone',
                'color'   => '#059669',
                'bg'      => 'rgba(5, 150, 105, 0.08)',
                'url'     => route('rektor.view.dispositions'),
                'details' => [
                    'LPM memverifikasi kelengkapan bukti unit',
                    'Rektor mengirim disposisi & arahan tindak lanjut',
                ],
            ],
            [
                'no'      => '08',
                'phase'   => 'Evaluasi',
                'title'   => 'AMIA & OBE / CPL',
                'actor'   => 'Auditor & Kaprodi',
                'icon'    => 'solar:diploma-bold-duotone',
                'color'   => '#dc2626',
                'bg'      => 'rgba(220, 38, 38, 0.08)',
                'url'     => route('rektor.view.amia'),
                'details' => [
                    'Auditor mencatat temuan & PTK audit mutu',
                    'Kaprodi melaporkan ketercapaian CPL OBE',
                ],
            ],
        ];
    @endphp
    <style>
        .rektor-roadmap-card {
            border-radius: 1rem;
            border: 1px solid rgba(15, 23, 42, 0.08);
            position: relative;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .rektor-roadmap-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.10);
            border-color: rgba(79, 70, 229, 0.35);
        }
        .rektor-step-node {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 0.82rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            flex-shrink: 0;
        }
    </style>
    <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden">
        <div class="card-header border-0 py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2 text-white"
             style="background: linear-gradient(120deg, #4f46e5 0%, #2563eb 55%, #0ea5e9 100%);">
            <div class="d-flex align-items-center gap-3">
                <span class="p-2 rounded-3 d-inline-flex align-items-center justify-content-center" style="background: rgba(255,255,255,0.2);">
                    <iconify-icon icon="solar:route-bold-duotone" class="fs-5 text-white"></iconify-icon>
                </span>
                <div>
                    <h6 class="fw-bold mb-0 text-white">Roadmap Alur Program Kerja Rektor (Siklus SPMI)</h6>
                    <small class="opacity-90">Panduan urutan kerja dari perencanaan Renstra hingga audit mutu AMIA &amp; OBE.</small>
                </div>
            </div>
            <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold text-white border border-white border-opacity-50"
                    style="background: rgba(255,255,255,0.16);"
                    data-bs-toggle="collapse" data-bs-target="#rektorRoadmapCollapse" aria-expanded="true">
                Tampilkan / Sembunyikan
            </button>
        </div>
        <div class="collapse show" id="rektorRoadmapCollapse">
            <div class="card-body p-4" style="background: linear-gradient(180deg, #f1f5f9 0%, #ffffff 100%);">
                {{-- Indikator 3 Fase Utama --}}
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2 fw-semibold">
                        1. Perencanaan (Tahap 01–04)
                    </span>
                    <iconify-icon icon="solar:arrow-right-line-duotone" class="text-muted"></iconify-icon>
                    <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-2 fw-semibold">
                        2. Pelaksanaan (Tahap 05–06)
                    </span>
                    <iconify-icon icon="solar:arrow-right-line-duotone" class="text-muted"></iconify-icon>
                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 fw-semibold">
                        3. Evaluasi &amp; Audit Mutu (Tahap 07–08)
                    </span>
                </div>

                <div class="row g-3">
                    @foreach($rektorRoadmap as $step)
                        <div class="col-12 col-md-6 col-xl-3 d-flex align-items-stretch">
                            <div class="rektor-roadmap-card p-3 w-100 d-flex flex-column justify-content-between"
                                 style="border-top: 4px solid {{ $step['color'] }}; background: linear-gradient(160deg, {{ $step['bg'] }} 0%, #ffffff 62%);">
                                <svg class="position-absolute bottom-0 end-0" width="90" height="72" viewBox="0 0 90 72" fill="none" style="pointer-events: none; opacity: 0.14;">
                                    <circle cx="72" cy="58" r="34" fill="{{ $step['color'] }}"/>
                                </svg>
                                <div class="position-relative">
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                        <div class="d-flex align-items-start gap-2" style="flex: 1 1 0%; min-width: 0;">
                                            <span class="rektor-step-node shadow-2xs" style="background: {{ $step['color'] }};">
                                                {{ $step['no'] }}
                                            </span>
                                            <div style="flex: 1 1 0%; min-width: 0;">
                                                <span class="badge rounded-pill fw-semibold text-wrap text-start" style="background: {{ $step['bg'] }}; color: {{ $step['color'] }}; font-size: 0.68rem;">
                                                    {{ $step['phase'] }} &bull; {{ $step['actor'] }}
                                                </span>
                                                <h6 class="fw-bold text-dark mb-0 mt-1">{{ $step['title'] }}</h6>
                                            </div>
                                        </div>
                                        <iconify-icon icon="{{ $step['icon'] }}" class="fs-5 flex-shrink-0 mt-1" style="color: {{ $step['color'] }};"></iconify-icon>
                                    </div>

                                    <ul class="ps-3 mb-3 text-muted small d-flex flex-column gap-1" style="line-height: 1.45;">
                                        @foreach($step['details'] as $detail)
                                            <li>{{ $detail }}</li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="position-relative pt-2 border-top d-flex justify-content-end">
                                    <a href="{{ $step['url'] }}" class="btn btn-sm rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1"
                                       style="background: {{ $step['bg'] }}; color: {{ $step['color'] }};">
                                        <span>Buka Menu</span>
                                        <iconify-icon icon="solar:arrow-right-line-duotone" class="fs-4"></iconify-icon>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Baris Widget KPI Statistik --}}
    <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-primary">Program Kerja Aktif</span>
                        <div class="p-2 bg-primary-subtle rounded-circle text-primary"><i class="ti ti-target-arrow fs-5"></i></div>
                    </div>
                    <h2 class="fw-bold mb-1 text-primary" id="kpi-total-programs">0</h2>
                    <span class="fs-2 text-muted"><span id="kpi-total-targets">0</span> Target Unit Tertaut</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-success">Total Pagu RKAT</span>
                        <div class="p-2 bg-success-subtle rounded-circle text-success"><i class="ti ti-wallet fs-5"></i></div>
                    </div>
                    <h3 class="fw-bold mb-1 text-success" id="kpi-total-budget">Rp 0</h3>
                    <span class="fs-2 text-muted">Alokasi Anggaran Program</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #ecfeff 0%, #ffffff 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-info">Serapan Anggaran</span>
                        <div class="p-2 bg-info-subtle rounded-circle text-info"><i class="ti ti-chart-pie fs-5"></i></div>
                    </div>
                    <h3 class="fw-bold mb-1 text-info" id="kpi-absorbed-budget">Rp 0</h3>
                    <span class="fs-2 text-muted" id="kpi-absorption-pct">0% dari total pagu</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-danger">Disposisi Pending</span>
                        <div class="p-2 bg-danger-subtle rounded-circle text-danger"><i class="ti ti-alert-triangle fs-5"></i></div>
                    </div>
                    <h2 class="fw-bold mb-1 text-danger" id="kpi-pending-dispositions">0</h2>
                    <a href="{{ route('rektor.view.dispositions') }}" class="fs-2 text-danger text-decoration-underline">Lihat arahan pimpinan &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris Grafik Monitoring --}}
    <div class="row">
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-1">Status Capaian (Traffic Light)</h5>
                    <p class="text-muted fs-2 mb-3">Distribusi status seluruh target unit kerja</p>
                    <div id="chart-traffic-light"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-1">Leaderboard Capaian Unit Kerja (%)</h5>
                    <p class="text-muted fs-2 mb-3">Perbandingan rata-rata realisasi fisik antar Fakultas, Prodi, dan Biro</p>
                    <div id="chart-leaderboard"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Ringkasan Target & Monitoring Cepat --}}
    <div class="card">
        <div class="card-body">
            <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h4 class="card-title mb-0">Matriks Monitoring Target Unit Kerja</h4>
                    <span class="text-muted fs-2">Pantau progres realisasi dan kirim disposisi cepat pada program yang tertinggal</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('rektor.view.programs') }}" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-list-details fs-4"></i> <span>Kelola Program Kerja</span>
                    </a>
                    <button type="button" id="btn-reload-dashboard" class="btn btn-light-info text-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Refresh</span>
                    </button>
                </div>
            </div>

            <div class="w-100 overflow-hidden">
                <table id="dashboard_targets_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th style="width: 25px;"></th>
                            <th>Program Kerja Rektor</th>
                            <th>Unit Pelaksana</th>
                            <th>Target Tahunan</th>
                            <th>Realisasi</th>
                            <th>Capaian (%)</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 60px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Kirim Disposisi Cepat dari Dashboard --}}
<div class="modal fade" id="modal-quick-disposition" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-quick-disposition">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="ti ti-send text-danger me-2"></i>Kirim Disposisi Pimpinan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="program_unit_target_id" id="disp_target_id">
                    <input type="hidden" name="recipient_unit_kerja_id" id="disp_unit_id">
                    <div class="alert alert-light border mb-3">
                        <div class="fs-2 text-muted">Program Kerja:</div>
                        <div class="fw-bold text-dark" id="disp_program_title">-</div>
                        <div class="fs-2 text-primary mt-1">Unit Tujuan: <span id="disp_unit_name" class="fw-semibold">-</span></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Instruksi / Catatan Arahan Rektor <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="instruction" rows="4" required placeholder="Tuliskan arahan percepatan atau evaluasi..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Batas Waktu Tindak Lanjut</label>
                        <input type="date" class="form-control" name="deadline_date">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger" id="btn-send-disposition">Kirim Disposisi</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    const Toast = Swal.mixin({
        toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true
    });

    let chartTrafficLight, chartLeaderboard;

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }

    function loadDashboardSummary() {
        let fiscalYear = $('#filter_fiscal_year').val();
        $.get("{{ route('rektor.ajax.dashboard.summary') }}", { fiscal_year: fiscalYear }, function(res) {
            let d = res.data;
            let kpi = d.kpi_cards;

            $('#kpi-total-programs').text(kpi.total_programs);
            $('#kpi-total-targets').text(kpi.total_unit_targets);
            $('#kpi-total-budget').text(formatRupiah(kpi.total_budget));
            $('#kpi-absorbed-budget').text(formatRupiah(kpi.absorbed_budget));
            $('#kpi-pending-dispositions').text(kpi.pending_dispositions);

            let absPct = kpi.total_budget > 0 ? ((kpi.absorbed_budget / kpi.total_budget) * 100).toFixed(1) : 0;
            $('#kpi-absorption-pct').text(`${absPct}% dari total pagu`);

            // 1. Render Chart Traffic Light
            let tlLabels = Object.keys(d.traffic_light);
            let tlSeries = tlLabels.map(k => d.traffic_light[k].count);
            let tlColors = tlLabels.map(k => d.traffic_light[k].color);

            if (chartTrafficLight) chartTrafficLight.destroy();
            chartTrafficLight = new ApexCharts(document.querySelector("#chart-traffic-light"), {
                series: tlSeries.length ? tlSeries : [1],
                labels: tlLabels.length ? tlLabels : ['Belum ada data'],
                colors: tlColors.length ? tlColors : ['#e2e8f0'],
                chart: { type: 'donut', height: 290 },
                legend: { position: 'bottom' },
                noData: { text: 'Belum ada data target' }
            });
            chartTrafficLight.render();

            // 2. Render Chart Leaderboard Unit
            let unitNames = d.unit_leaderboard.map(u => u.unit_name);
            let unitPcts  = d.unit_leaderboard.map(u => u.achievement_pct);

            if (chartLeaderboard) chartLeaderboard.destroy();
            chartLeaderboard = new ApexCharts(document.querySelector("#chart-leaderboard"), {
                series: [{ name: 'Capaian (%)', data: unitPcts }],
                chart: { type: 'bar', height: 290, toolbar: { show: false } },
                plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '55%' } },
                xaxis: { categories: unitNames, max: 100 },
                colors: ['#5d87ff'],
                dataLabels: { enabled: true, formatter: val => val + '%' },
                noData: { text: 'Belum ada data unit' }
            });
            chartLeaderboard.render();
        });
    }

    let table = $('#dashboard_targets_table').DataTable({
        autoWidth: false,
        processing: true,
        responsive: { details: { type: 'column', target: 0 } },
        ajax: {
            url: "{{ route('rektor.ajax.targets.index') }}",
            type: "GET",
            data: function(d) {
                d.fiscal_year = $('#filter_fiscal_year').val();
                d.unit_kerja_id = $('#filter_unit_kerja_id').val();
            },
            dataSrc: res => res.data || []
        },
        columns: [
            { data: null, defaultContent: '', className: 'dtr-control', orderable: false, searchable: false },
            {
                data: null,
                render: row => `
                    <div>
                        <span class="badge bg-primary-subtle text-primary fs-1 mb-1">${row.rector_program?.code || '-'}</span>
                        <h6 class="fs-3 fw-semibold mb-0">${row.rector_program?.title || '-'}</h6>
                    </div>`
            },
            { data: null, render: row => `<span class="fw-semibold">${row.unit_kerja?.nama_unit || '-'}</span>` },
            {
                data: null,
                render: row => `${Number(row.target_annual).toLocaleString('id-ID')} <small class="text-muted">${row.measurement_unit?.name || ''}</small>`
            },
            {
                data: null,
                render: row => `${Number(row.realizations_sum_achieved_value || 0).toLocaleString('id-ID')} <small class="text-muted">${row.measurement_unit?.name || ''}</small>`
            },
            {
                data: null,
                render: row => {
                    let target = parseFloat(row.target_annual) || 0;
                    let achieved = parseFloat(row.realizations_sum_achieved_value) || 0;
                    let pct = target > 0 ? Math.min(100, Math.round((achieved / target) * 100)) : 0;
                    let barColor = pct >= 80 ? 'bg-success' : (pct >= 50 ? 'bg-warning' : 'bg-danger');
                    return `
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress w-100" style="height: 8px;">
                                <div class="progress-bar ${barColor}" style="width: ${pct}%"></div>
                            </div>
                            <span class="fs-2 fw-bold">${pct}%</span>
                        </div>`;
                }
            },
            {
                data: null,
                render: row => {
                    if (!row.status) return '<span class="badge bg-secondary-subtle text-secondary">Belum Dinilai</span>';
                    return `<span class="badge text-white fw-semibold" style="background-color: ${row.status.color_hex || '#64748b'}">${row.status.name}</span>`;
                }
            },
            {
                data: null, orderable: false, className: 'text-center',
                render: row => `
                    <div class="dropdown dropstart">
                        <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                        <ul class="dropdown-menu">
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center gap-2 text-danger btn-quick-disp"
                                    data-target-id="${row.id}"
                                    data-unit-id="${row.unit_kerja_id}"
                                    data-unit-name="${row.unit_kerja?.nama_unit || ''}"
                                    data-prog-title="${row.rector_program?.title || ''}">
                                    <i class="ti ti-send fs-4"></i> Kirim Disposisi
                                </button>
                            </li>
                            <li>
                                <a href="{{ route('rektor.view.realizations') }}" class="dropdown-item d-flex align-items-center gap-2">
                                    <i class="ti ti-file-check fs-4"></i> Cek Realisasi & Bukti
                                </a>
                            </li>
                        </ul>
                    </div>`
            }
        ],
        language: { search: "", searchPlaceholder: "Cari program / unit..." }
    });

    loadDashboardSummary();

    $('#filter_fiscal_year, #filter_unit_kerja_id').on('change', function() {
        loadDashboardSummary();
        table.ajax.reload();
    });

    $('#btn-reload-dashboard').on('click', function() {
        loadDashboardSummary();
        table.ajax.reload(null, false);
    });

    $(document).on('click', '.btn-quick-disp', function() {
        $('#form-quick-disposition')[0].reset();
        $('#disp_target_id').val($(this).data('target-id'));
        $('#disp_unit_id').val($(this).data('unit-id'));
        $('#disp_unit_name').text($(this).data('unit-name'));
        $('#disp_program_title').text($(this).data('prog-title'));
        $('#modal-quick-disposition').modal('show');
    });

    $('#form-quick-disposition').on('submit', function(e) {
        e.preventDefault();
        let btn = $('#btn-send-disposition');
        btn.prop('disabled', true).text('Mengirim...');

        $.post("{{ route('rektor.ajax.dispositions.store') }}", $(this).serialize())
            .done(res => {
                $('#modal-quick-disposition').modal('hide');
                Toast.fire({ icon: 'success', title: res.message });
                loadDashboardSummary();
            })
            .fail(xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal mengirim disposisi', 'error'))
            .always(() => btn.prop('disabled', false).text('Kirim Disposisi'));
    });
});
</script>
@endpush