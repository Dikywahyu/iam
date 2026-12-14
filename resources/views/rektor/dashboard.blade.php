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

    {{-- Roadmap Alur Program Kerja Rektor --}}
    @php
        $rektorRoadmap = [
            ['no' => 1, 'title' => 'Master Referensi',    'desc' => 'Isi status progres, satuan, IKU & verifikasi', 'icon' => 'solar:settings-bold-duotone',       'color' => 'secondary', 'url' => route('rektor.view.referensi')],
            ['no' => 2, 'title' => 'Periode Renstra',     'desc' => 'Buat & aktifkan periode Renstra berjalan',     'icon' => 'solar:calendar-bold-duotone',       'color' => 'primary',   'url' => route('rektor.view.renstra')],
            ['no' => 3, 'title' => 'Pilar & IKU',         'desc' => 'Susun Misi, Sasaran & Indikator Kinerja',      'icon' => 'solar:layers-bold-duotone',         'color' => 'info',      'url' => route('rektor.view.pilar')],
            ['no' => 4, 'title' => 'Program & Target',    'desc' => 'Tetapkan program kerja & target tiap unit',    'icon' => 'solar:target-bold-duotone',         'color' => 'success',   'url' => route('rektor.view.programs')],
            ['no' => 5, 'title' => 'Kanban Rencana Aksi', 'desc' => 'Unit menyusun & memantau rencana aksi',        'icon' => 'solar:kanban-bold-duotone',         'color' => 'warning',   'url' => route('rektor.view.kanban')],
            ['no' => 6, 'title' => 'Realisasi & Bukti',   'desc' => 'Laporkan capaian & unggah bukti dokumen',      'icon' => 'solar:upload-square-bold-duotone',  'color' => 'primary',   'url' => route('rektor.view.realisasi')],
            ['no' => 7, 'title' => 'Verifikasi & Disposisi','desc' => 'Validasi LPM & arahan/disposisi pimpinan',   'icon' => 'solar:verified-check-bold-duotone', 'color' => 'success',   'url' => route('rektor.view.disposisi')],
            ['no' => 8, 'title' => 'AMIA & OBE/CPL',      'desc' => 'Audit mutu internal & ketercapaian CPL',       'icon' => 'solar:diploma-bold-duotone',        'color' => 'danger',    'url' => route('rektor.view.amia')],
        ];
    @endphp
    <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="p-2 rounded-3 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center">
                    <iconify-icon icon="solar:route-bold-duotone" class="fs-5"></iconify-icon>
                </span>
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Roadmap Alur Program Kerja Rektor</h6>
                    <small class="text-muted">Ikuti urutan langkah berikut dari perencanaan hingga audit mutu (klik kartu untuk langsung membuka menu).</small>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold" data-bs-toggle="collapse" data-bs-target="#rektorRoadmapCollapse" aria-expanded="true">
                Tampilkan / Sembunyikan
            </button>
        </div>
        <div class="collapse show" id="rektorRoadmapCollapse">
            <div class="card-body p-4" style="background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);">
                <div class="row g-3">
                    @foreach($rektorRoadmap as $step)
                        <div class="col-6 col-md-4 col-xl-3">
                            <a href="{{ $step['url'] }}" class="text-decoration-none d-block h-100">
                                <div class="p-3 rounded-3 border bg-white h-100 shadow-2xs position-relative" style="transition: transform 0.18s ease;">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge rounded-pill bg-{{ $step['color'] }} text-white fw-bold px-2 py-1">
                                            Tahap {{ $step['no'] }}
                                        </span>
                                        <iconify-icon icon="{{ $step['icon'] }}" class="fs-5 text-{{ $step['color'] }}"></iconify-icon>
                                    </div>
                                    <div class="fw-bold text-dark small mb-1">{{ $step['title'] }}</div>
                                    <div class="text-muted" style="font-size: 0.76rem; line-height: 1.4;">{{ $step['desc'] }}</div>
                                </div>
                            </a>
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