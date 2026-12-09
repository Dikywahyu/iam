@extends('layouts.app')

@section('title', 'Dashboard Eksekutif - Campus Activity Feed')

@section('content')
<div class="container-fluid">
    {{-- Header --}}
    <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden">
        <div class="card-body p-4" style="background: linear-gradient(135deg, rgba(79, 70, 229, 0.1) 0%, rgba(14, 165, 233, 0.08) 100%);">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary fw-semibold px-3 py-1 mb-2">
                        {{ $isCampusWide ? 'Monitoring Seluruh Kampus' : 'Monitoring Unit / Fakultas Binaan' }}
                    </span>
                    <h4 class="fw-bold mb-1 text-dark">Dashboard Eksekutif Campus Activity Feed</h4>
                    <p class="text-muted mb-0">Pantau grafik keaktifan pegawai harian &amp; per unit, filter laporan kinerja, dan ekspor arsip PDF/Excel.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('activity_feed.index') }}" class="btn btn-light border rounded-pill px-3 fw-semibold">
                        <iconify-icon icon="solar:arrow-left-line-duotone" class="me-1 align-middle"></iconify-icon> Kembali ke Feed
                    </a>
                    <a href="{{ route('activity_feed.export', array_merge(request()->query(), ['scope' => 'executive', 'format' => 'excel'])) }}"
                       class="btn btn-success rounded-pill px-3 fw-semibold">
                        <iconify-icon icon="solar:file-download-bold-duotone" class="me-1 align-middle"></iconify-icon> Export Excel
                    </a>
                    <a href="{{ route('activity_feed.export', array_merge(request()->query(), ['scope' => 'executive', 'format' => 'pdf'])) }}"
                       target="_blank"
                       class="btn btn-danger rounded-pill px-3 fw-semibold">
                        <iconify-icon icon="solar:printer-bold-duotone" class="me-1 align-middle"></iconify-icon> Cetak / PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Lanjutan --}}
    <div class="card border-0 shadow-sm mb-4 rounded-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('activity_feed.executive') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Nama Pegawai</label>
                    <select name="employee_id" class="form-select">
                        <option value="">-- Semua Pegawai --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ (int)$employeeId === (int)$emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Unit / Fakultas</label>
                    <select name="unit_id" class="form-select">
                        <option value="">-- Semua Unit --</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}" {{ (int)$unitId === (int)$u->id ? 'selected' : '' }}>{{ $u->nama_unit }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small">Sampai Tanggal</label>
                    <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small">Kategori Hashtag</label>
                    <input type="text" name="hashtag" class="form-control" value="{{ $hashtag }}" placeholder="misal: Tridharma">
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('activity_feed.executive') }}" class="btn btn-light border rounded-pill px-3">Reset Filter</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Terapkan Filter</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Grafik Keaktifan --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-1">Tren Keaktifan Harian (14 Hari Terakhir)</h6>
                    <small class="text-muted d-block mb-3">Jumlah laporan aktivitas harian yang dibagikan pegawai</small>
                    <div id="chart-daily-activity" style="min-height: 270px;"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-1">Keaktifan per Unit / Fakultas</h6>
                    <small class="text-muted d-block mb-3">Distribusi postingan aktivitas sesuai filter aktif</small>
                    <div id="chart-unit-activity" style="min-height: 270px;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Rekap Aktivitas --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0">Daftar Aktivitas ({{ $allMatching->count() }} Catatan)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tgl. Kegiatan / Posting</th>
                            <th>Pegawai</th>
                            <th>Unit / Fakultas</th>
                            <th>Aktivitas &amp; Tagar</th>
                            <th>Visibilitas</th>
                            <th>Interaksi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr>
                                <td class="text-nowrap">
                                    <div class="fw-semibold text-dark">Keg: {{ optional($post->activity_date ?? $post->created_at)->format('d/m/Y') }}</div>
                                    <small class="text-muted">Post: {{ $post->created_at->format('d/m/Y H:i') }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $post->author?->name ?? '-' }}</div>
                                    <small class="text-muted">{{ $post->author?->getRoleNames()->first() ?? '-' }}</small>
                                </td>
                                <td>{{ $post->unitKerja?->nama_unit ?? ($post->author?->karyawan?->unit_kerja ?? '-') }}</td>
                                <td style="max-width: 380px;">
                                    <div class="text-body small">{{ \Illuminate\Support\Str::limit($post->content, 160) }}</div>
                                    @if(!empty($post->hashtags))
                                        <div class="mt-1 d-flex flex-wrap gap-1">
                                            @foreach($post->hashtags as $tag)
                                                <span class="badge bg-primary-subtle text-primary">#{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-dark">{{ strtoupper($post->visibility) }}</span>
                                </td>
                                <td class="text-nowrap small">
                                    👏 {{ $post->reactions->count() }} &bull; 💬 {{ $post->comments->count() }}
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('activity_feed.index', ['post' => $post->id]) }}" class="btn btn-sm btn-light-primary text-primary rounded-pill px-3">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada aktivitas pada filter yang dipilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $execChartConfig = [
        'dailyLabels' => $dailyLabels->values()->all(),
        'dailySeries' => $dailySeries,
        'unitLabels'  => $unitLabels->values()->all(),
        'unitSeries'  => $unitSeries->values()->all(),
    ];
@endphp
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cfg = @json($execChartConfig);

    if (document.querySelector('#chart-daily-activity')) {
        new ApexCharts(document.querySelector('#chart-daily-activity'), {
            chart: { type: 'area', height: 265, toolbar: { show: false } },
            series: [{ name: 'Postingan Aktivitas', data: cfg.dailySeries }],
            xaxis: { categories: cfg.dailyLabels },
            colors: ['#4f46e5'],
            stroke: { curve: 'smooth', width: 3 },
            fill: { type: 'gradient', gradient: { opacityFrom: 0.45, opacityTo: 0.05 } },
            dataLabels: { enabled: false },
        }).render();
    }

    if (document.querySelector('#chart-unit-activity')) {
        new ApexCharts(document.querySelector('#chart-unit-activity'), {
            chart: { type: 'bar', height: 265, toolbar: { show: false } },
            series: [{ name: 'Total Aktivitas', data: cfg.unitSeries }],
            xaxis: { categories: cfg.unitLabels },
            plotOptions: { bar: { horizontal: true, borderRadius: 6 } },
            colors: ['#0ea5e9'],
            dataLabels: { enabled: true },
        }).render();
    }
});
</script>
@endpush
