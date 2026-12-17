@extends('layouts.app')

@section('title', 'Data Karyawan')

@push('styles')
<!-- Select2 CSS CDN -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<!-- DataTables Bootstrap 5 Core & Responsive CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" />

<style>
    /* Styling Tombol Bulat (+) dan (-) Responsive */
    table.dataTable.dtr-column > tbody > tr > td.dtr-control,
    table.dataTable.dtr-column > tbody > tr > th.dtr-control {
        position: relative;
        cursor: pointer;
        text-align: center;
    }
    table.dataTable.dtr-column > tbody > tr > td.dtr-control:before,
    table.dataTable.dtr-column > tbody > tr > th.dtr-control:before {
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        height: 18px !important;
        width: 18px !important;
        line-height: 16px !important;
        border-radius: 50% !important;
        background-color: #5d87ff !important;
        border: 2px solid #ffffff !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.15) !important;
        color: #ffffff !important;
        content: '+' !important;
        font-family: monospace !important;
        font-weight: bold !important;
        display: block !important;
        position: absolute !important;
        text-indent: 0 !important;
        text-align: center !important;
    }
    table.dataTable.dtr-column > tbody > tr.parent > td.dtr-control:before,
    table.dataTable.dtr-column > tbody > tr.parent > th.dtr-control:before {
        background-color: #fa896b !important;
        content: '-' !important;
    }

    /* Penataan Child Row (Accordion di Bawah) */
    ul.dtr-details {
        display: inline-block !important;
        list-style-type: none !important;
        margin: 0 !important;
        padding: 0.5rem 1rem !important;
        width: 100% !important;
    }
    ul.dtr-details > li {
        border-bottom: 1px dashed #dfe5ef !important;
        padding: 0.5rem 0 !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
    }
    ul.dtr-details > li:last-child {
        border-bottom: none !important;
    }
    ul.dtr-details .dtr-title {
        font-weight: 600 !important;
        color: #5a6a85 !important;
        min-width: 140px;
    }
    ul.dtr-details .dtr-data {
        text-align: right;
    }
    .dropdown-menu {
        z-index: 1060 !important;
    }

    /* Pastikan SweetAlert2 selalu berada di atas Bootstrap Modal & Input bisa diklik */
    .swal2-container {
        z-index: 2000 !important;
    }
    .swal2-input, .swal2-select, .swal2-textarea {
        pointer-events: auto !important;
    }

    /* Animasi Ulang Tahun Hari Ini */
    @keyframes pulse-birthday {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 107, 107, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(255, 107, 107, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 107, 107, 0); }
    }
    .badge-birthday {
        animation: pulse-birthday 2s infinite;
        background-color: #ff4d4f !important;
        color: white !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    {{-- Breadcrumb --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Data Karyawan & Relasi</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">Kepegawaian</li>
                            <li class="breadcrumb-item active" aria-current="page">Data Karyawan</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>
    
    <!-- Baris Widget Statistik -->
    <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%);">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-primary">Total Pegawai</span>
                        <div class="p-2 bg-primary-subtle rounded-circle text-primary"><i class="ti ti-users fs-5"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0 text-primary" id="widget-total-pegawai">0</h2>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-success">Laki-laki</span>
                        <div class="p-2 bg-success-subtle rounded-circle text-success"><i class="ti ti-gender-male fs-5"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0 text-success" id="widget-laki">0</h2>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%);">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-danger">Perempuan</span>
                        <div class="p-2 bg-danger-subtle rounded-circle text-danger"><i class="ti ti-gender-female fs-5"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0 text-danger" id="widget-perempuan">0</h2>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%);">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-warning">Sudah Menikah</span>
                        <div class="p-2 bg-warning-subtle rounded-circle text-warning"><i class="ti ti-rings fs-5"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0 text-warning" id="widget-menikah">0</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris Grafik 1 -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-3">Sebaran Gender</h5>
                    <div id="chart-gender"></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-3">Status Pernikahan</h5>
                    <div id="chart-nikah"></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-3">Jumlah Kepemilikan Anak</h5>
                    <div id="chart-anak"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Baris Grafik 2 -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-3">Sebaran Pendidikan</h5>
                    <div id="chart-pendidikan"></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-3">Sebaran Jabatan Fungsional</h5>
                    <div id="chart-jabfung"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris Grafik 3: Evaluasi Pengambilan Cuti & Izin -->
    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h5 class="card-title fw-semibold mb-0">Evaluasi Tren Pengambilan Cuti &amp; Izin (<span id="eval-year-label">{{ date('Y') }}</span>)</h5>
                            <small class="text-muted">Perbandingan jumlah pengajuan cuti, hari cuti, dan pengajuan izin per bulan</small>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-primary-subtle text-primary fw-semibold" id="eval-badge-cuti">Cuti: 0x (0 hr)</span>
                            <span class="badge bg-info-subtle text-info fw-semibold" id="eval-badge-izin">Izin: 0x</span>
                        </div>
                    </div>
                    <div id="chart-cuti-izin-bulanan"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-1">Komposisi Jenis Cuti &amp; Izin</h5>
                    <small class="text-muted d-block mb-3">Distribusi kategori cuti &amp; izin berdasarkan filter karyawan aktif</small>
                    <div id="chart-cuti-izin-jenis"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- WIDGET ULANG TAHUN MINGGU INI -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm overflow-hidden" style="background: linear-gradient(135deg, #fff1f2 0%, #ffffff 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 bg-danger-subtle rounded-circle text-danger">
                                <i class="ti ti-cake fs-5"></i>
                            </div>
                            <h5 class="card-title fw-semibold mb-0 text-dark">Ulang Tahun Minggu Ini 🎉</h5>
                        </div>
                        <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill fw-semibold" id="count-birthday">0 Orang</span>
                    </div>
                    
                    <!-- Container Daftar Ulang Tahun -->
                    <div class="row g-3" id="container-birthday-list">
                        <div class="col-12 text-center text-muted py-3">
                            <div class="spinner-border spinner-border-sm text-danger me-2" role="status"></div> Memuat data ulang tahun...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Container Tabel Data -->
    <div class="card">
        <div class="card-body">
            <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <h4 class="card-title mb-0">Daftar Karyawan</h4>
                    <!-- Tombol Toggle Filter (Default Hidden) -->
                    <button type="button" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 ms-2" data-bs-toggle="collapse" data-bs-target="#filter-panel" aria-expanded="false" aria-controls="filter-panel">
                        <i class="ti ti-filter fs-4"></i> <span>Filter Data</span>
                        <span id="badge-active-filter" class="badge bg-primary text-white rounded-pill ms-1 d-none">0</span>
                    </button>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button type="button" id="btn-delete-massal" class="btn btn-danger d-none align-items-center gap-2">
                        <i class="ti ti-trash fs-4"></i> <span>Hapus Terpilih (<span id="count-selected">0</span>)</span>
                    </button>
                    <button type="button" id="btn-export-excel" class="btn btn-outline-success d-flex align-items-center gap-2">
                        <i class="ti ti-file-spreadsheet fs-4"></i> <span>Export Excel</span>
                    </button>
                    <button type="button" id="btn-sync" class="btn btn-success d-flex align-items-center gap-2">
                        <i class="ti ti-refresh fs-4"></i> <span>Sinkronisasi API Lama</span>
                    </button>
                    <button type="button" id="btn-add" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-user-plus fs-4"></i> <span>Tambah Karyawan</span>
                    </button>
                    <button type="button" id="btn-reload-table" class="btn btn-primary btn-light-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span class="d-none d-md-block">Reload</span>
                    </button>
                </div>
            </div>

            <!-- PANEL FILTER (DEFAULT HIDDEN MENGGUNAKAN CLASS COLLAPSE) -->
            <div class="collapse mb-4" id="filter-panel">
                <div class="card card-body bg-light-subtle border shadow-none p-3 mb-0">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <h6 class="fw-bold mb-0 text-primary d-flex align-items-center gap-2">
                            <i class="ti ti-adjustments-horizontal fs-5"></i> Filter Pencarian Spesifik
                        </h6>
                        <button type="button" id="btn-reset-filter" class="btn btn-sm btn-light-danger text-danger d-flex align-items-center gap-1 py-1 px-2">
                            <i class="ti ti-filter-off fs-4"></i> Reset Filter
                        </button>
                    </div>
                    <div class="row g-3">
                        <!-- 1. Filter Jabfung -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <label class="form-label fs-2 fw-semibold text-muted mb-1">Jabatan Fungsional</label>
                            <select class="form-select form-select-sm filter-input" id="filter_jabfung">
                                <option value="">Semua Jabfung</option>
                                <option value="none">Belum Memiliki Jabfung</option>
                                @isset($listJabfung)
                                    @foreach($listJabfung as $jf)
                                        @php
                                            $namaJf = $jf->nama_jabatan ?? $jf->nama_jabatan_fungsional ?? $jf->nama ?? '';
                                        @endphp
                                        <option value="{{ $jf->kode }}">
                                            {{ $jf->kode }}{{ $namaJf ? ' - ' . $namaJf : '' }}
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>

                        <!-- 2. Filter Pendidikan -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <label class="form-label fs-2 fw-semibold text-muted mb-1">Jenjang Pendidikan</label>
                            <select class="form-select form-select-sm filter-input" id="filter_pendidikan">
                                <option value="">Semua Pendidikan</option>
                                @if(isset($listPendidikan) && $listPendidikan->count() > 0)
                                    @foreach($listPendidikan as $jenjang)
                                        <option value="{{ $jenjang }}">{{ strtoupper($jenjang) }}</option>
                                    @endforeach
                                @else
                                    <option value="S3">S3</option>
                                    <option value="S2">S2</option>
                                    <option value="S1">S1</option>
                                    <option value="D4">D4</option>
                                    <option value="D3">D3</option>
                                    <option value="SMA">SMA / Sederajat</option>
                                @endif
                            </select>
                        </div>

                        <!-- 3. Filter Gender -->
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label class="form-label fs-2 fw-semibold text-muted mb-1">Gender</label>
                            <select class="form-select form-select-sm filter-input" id="filter_gender">
                                <option value="">Semua Gender</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>

                        <!-- 4. Filter Status Pernikahan -->
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label class="form-label fs-2 fw-semibold text-muted mb-1">Status Pernikahan</label>
                            <select class="form-select form-select-sm filter-input" id="filter_status_nikah">
                                <option value="">Semua Status</option>
                                <option value="Belum Menikah">Belum Menikah</option>
                                <option value="Menikah">Menikah / Kawin</option>
                                <option value="Cerai Hidup">Cerai Hidup</option>
                                <option value="Cerai Mati">Cerai Mati</option>
                            </select>
                        </div>

                        <!-- 5. Filter Jumlah Anak -->
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label class="form-label fs-2 fw-semibold text-muted mb-1">Jumlah Anak</label>
                            <select class="form-select form-select-sm filter-input" id="filter_jumlah_anak">
                                <option value="">Semua</option>
                                <option value="0">0 Anak (Belum Punya)</option>
                                <option value="1">1 Anak</option>
                                <option value="2">2 Anak</option>
                                <option value="3+">3+ Anak</option>
                            </select>
                        </div>

                        <!-- 6. Filter Status Pegawai -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <label class="form-label fs-2 fw-semibold text-muted mb-1">Status Kepegawaian</label>
                            <select class="form-select form-select-sm filter-input" id="filter_status_pegawai">
                                <option value="">Semua Status Pegawai</option>
                                <option value="tetap">Pegawai Tetap</option>
                                <option value="kontrak">Kontrak</option>
                                <option value="prakaryawan">Prakaryawan</option>
                                <option value="magang">Magang</option>
                                <option value="dosen lb">Dosen LB</option>
                                <option value="non aktif">Non Aktif</option>
                            </select>
                        </div>

                        <!-- 7. Filter Homebase -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <label class="form-label fs-2 fw-semibold text-muted mb-1">Homebase</label>
                            <select class="form-select form-select-sm filter-input" id="filter_homebase">
                                <option value="">Semua Homebase</option>
                                <option value="internal">Internal</option>
                                <option value="external">External</option>
                            </select>
                        </div>
                        
                        <!-- 8. Filter Tipe Karyawan (BARU) -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <label class="form-label fs-2 fw-semibold text-muted mb-1">Tipe Karyawan</label>
                            <select class="form-select form-select-sm filter-input" id="filter_type">
                                <option value="">Semua Tipe</option>
                                <option value="Tendik">Tendik</option>
                                <option value="Dosen tetap">Dosen Tetap</option>
                                <option value="Dosen LB">Dosen LB</option>
                                <option value="Outsourcing">Outsourcing</option>
                            </select>
                        </div>
                        
                        <!-- 9. Filter Jam Kerja: Dari Tanggal (BARU) -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <label class="form-label fs-2 fw-semibold text-muted mb-1">Jam Kerja (Dari Tanggal)</label>
                            <input type="date" class="form-control form-control-sm filter-input" id="filter_start_date" 
                                   value="{{ \Carbon\Carbon::now()->startOfWeek()->format('Y-m-d') }}">
                        </div>
                        
                        <!-- 10. Filter Jam Kerja: Sampai Tanggal (BARU) -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <label class="form-label fs-2 fw-semibold text-muted mb-1">Jam Kerja (Sampai Tanggal)</label>
                            <input type="date" class="form-control form-control-sm filter-input" id="filter_end_date" 
                                   value="{{ \Carbon\Carbon::now()->endOfWeek()->format('Y-m-d') }}">
                        </div>
                        
                    </div>
                </div>
            </div>

            <!-- Wrapper tanpa table-responsive agar DataTables Responsive aktif normal --> 
            <div class="w-100 overflow-hidden">
                <table id="karyawan_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th style="width: 25px;"></th> 
                            <th class="text-center" style="width: 30px;">
                                <input type="checkbox" id="check-all" class="form-check-input cursor-pointer shadow-sm">
                            </th>
                            <th>Karyawan</th>
                            <th>ID User</th>
                            <th>Jabatan</th>
                            <th>Jabatan Fungsional</th>
                            <th>Pendidikan Terakhir</th>
                            <th>Unit Kerja</th>
                            <th>Masa Kerja</th>
                            <th style="width: 175px;">Kehadiran & Jam Kerja</th> <!-- KOLOM BARU -->
                            <th style="width: 185px;">Cuti &amp; Izin ({{ date('Y') }})</th>
                            <th style="width: 140px;">Tipe & Homebase</th>
                            <th>Telepon</th>
                            <th style="width: 130px;">Status</th>
                            <th class="text-center" style="width: 50px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form Tambah / Edit Karyawan -->
<div class="modal fade" id="modal-karyawan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-karyawan">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">Tambah Karyawan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <!-- Key Hidden user_id -->
                    <input type="hidden" name="user_id" id="input_user_id">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">ID User (Sistem Lama)</label>
                            <input type="text" class="form-control" name="id_user" id="input_id_user" placeholder="Contoh: USR-001 (Opsional)">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Unit Kerja <span class="text-danger">*</span></label>
                            <select class="form-select select2" name="unit_kerja_id" id="input_unit_kerja_id" style="width: 100%;">
                                <option value="">Pilih Unit Kerja...</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Depan (First Name) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="first_name" id="input_first_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Belakang (Last Name)</label>
                            <input type="text" class="form-control" name="last_name" id="input_last_name">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Gender</label>
                            <select class="form-select" name="gender" id="input_gender">
                                <option value="">Pilih...</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Tempat Lahir</label>
                            <input type="text" class="form-control" name="tempat_lahir" id="input_tempat_lahir">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tanggal_lahir" id="input_tanggal_lahir">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Masuk</label>
                            <input type="date" class="form-control" name="tanggal_masuk" id="input_tanggal_masuk">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Status Pernikahan</label>
                            <select class="form-select" name="status_nikah" id="input_status_nikah">
                                <option value="">Pilih Status...</option>
                                <option value="Belum Menikah">Belum Menikah / Lajang</option>
                                <option value="Menikah">Menikah / Kawin</option>
                                <option value="Cerai Hidup">Cerai Hidup</option>
                                <option value="Cerai Mati">Cerai Mati</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea class="form-control" name="alamat" id="input_alamat" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" name="email" id="input_email">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Telepon / WhatsApp</label>
                            <input type="text" class="form-control" name="phone" id="input_phone">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">NIP Mesin Absensi</label>
                            <input type="text" class="form-control" name="nip_mesin" id="input_nip_mesin" placeholder="Contoh: 00001">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">NIDN</label>
                            <input type="text" class="form-control" name="nidn" id="input_nidn" placeholder="Contoh: 0712345678" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">NUPTK</label>
                            <input type="text" class="form-control" name="nuptk" id="input_nuptk" placeholder="Contoh: 1234567890123456" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jabatan</label>
                            <input type="text" class="form-control" name="jabatan" id="input_jabatan" placeholder="Contoh: Staff Akademik">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Status Pegawai <span class="text-danger">*</span></label>
                            <select class="form-select" name="status_pegawai" id="input_status_pegawai" required>
                                <option value="">Pilih Status...</option>
                                <option value="magang">Magang</option>
                                <option value="prakaryawan">Prakaryawan</option>
                                <option value="kontrak">Kontrak</option>
                                <option value="tetap">Pegawai Tetap</option>
                                <option value="dosen lb">Dosen LB</option>
                                <option value="non aktif">Non Aktif</option>
                            </select>
                        </div> 
                    </div> 
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-save">Simpan Data</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Audit Perhitungan Absensi -->
<div class="modal fade" id="modal-detail-absensi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <div>
                    <h5 class="modal-title fw-bold mb-0">Rincian Perhitungan Absensi</h5>
                    <small class="text-muted" id="absensi-detail-subtitle">-</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Ringkasan Atas -->
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <div class="p-2 border rounded bg-primary-subtle text-center">
                            <small class="text-muted d-block">Total Durasi</small>
                            <strong class="text-primary fs-4" id="absensi-summary-durasi">0 Jam 0 Menit</strong>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 border rounded bg-success-subtle text-center">
                            <small class="text-muted d-block">Hari Hadir</small>
                            <strong class="text-success fs-4" id="absensi-summary-hari">0 / 0 Hari</strong>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 border rounded bg-info-subtle text-center">
                            <small class="text-muted d-block">Persentase</small>
                            <strong class="text-info fs-4" id="absensi-summary-persen">0%</strong>
                        </div>
                    </div>
                </div>

                <!-- Tabel Rincian Harian -->
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle fs-2 mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Tap Awal (Masuk)</th>
                                <th>Tap Akhir (Keluar)</th>
                                <th>Durasi Dihitung</th>
                                <th>Log Mentah Mesin</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-detail-absensi">
                            <tr><td colspan="5" class="text-center text-muted">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail & Manajemen Relasi (Pendidikan, Keluarga & Jabfung) -->
<div class="modal fade" id="modal-detail" data-bs-focus="false" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Karyawan: <span id="detail-nama-karyawan" class="fw-bold text-primary"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="detail_karyawan_id">
                
                <!-- Nav Tabs -->
                <ul class="nav nav-tabs mb-3" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#tab-pendidikan" role="tab">
                            <span>Riwayat Pendidikan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#tab-keluarga" role="tab">
                            <span>Data Keluarga</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#tab-jabfung" role="tab">
                            <span>Jabatan Fungsional</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#tab-cuti-izin" role="tab">
                            <span>Riwayat Cuti &amp; Izin</span>
                        </a>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">
                    <!-- TAB PENDIDIKAN -->
                    <div class="tab-pane fade show active" id="tab-pendidikan" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-sm btn-primary" id="btn-add-pendidikan">
                                    <i class="ti ti-plus"></i> Tambah Pendidikan
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm w-100" id="table-pendidikan-list">
                                <thead class="table-light">
                                    <tr>
                                        <th>Jenjang</th>
                                        <th>Nama Institusi</th>
                                        <th>Jurusan</th>
                                        <th>Tahun Lulus</th>
                                        <th class="text-center" width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB KELUARGA -->
                    <div class="tab-pane fade" id="tab-keluarga" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-sm btn-primary" id="btn-add-keluarga">
                                    <i class="ti ti-plus"></i> Tambah Keluarga
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm w-100" id="table-keluarga-list">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama</th>
                                        <th>Hubungan</th>
                                        <th>Pekerjaan</th>
                                        <th>Telepon</th>
                                        <th class="text-center" width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB JABATAN FUNGSIONAL -->
                    <div class="tab-pane fade" id="tab-jabfung" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-sm btn-primary" id="btn-add-jabfung">
                                    <i class="ti ti-plus"></i> Tambah Jabatan Fungsional
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm w-100" id="table-jabfung-list">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Jabatan</th>
                                        <th>Angka Kredit</th>
                                        <th>Nomor SK</th>
                                        <th>Tanggal SK</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB RIWAYAT CUTI & IZIN -->
                    <div class="tab-pane fade" id="tab-cuti-izin" role="tabpanel">
                        <div class="row g-3 mb-3">
                            <div class="col-md-3 col-6">
                                <div class="p-3 rounded border bg-primary-subtle">
                                    <div class="fs-2 text-primary fw-semibold">Cuti Diambil ({{ date('Y') }})</div>
                                    <div class="fs-5 fw-bold text-primary" id="rel-cuti-taken">0x (0 hr)</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-3 rounded border bg-success-subtle">
                                    <div class="fs-2 text-success fw-semibold">Sisa Kuota Tahunan</div>
                                    <div class="fs-5 fw-bold text-success" id="rel-cuti-sisa">12 / 12 hr</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-3 rounded border bg-warning-subtle">
                                    <div class="fs-2 text-warning fw-semibold">Cuti Tambahan</div>
                                    <div class="fs-5 fw-bold text-warning" id="rel-cuti-tambahan">0x (0 hr)</div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-3 rounded border bg-info-subtle">
                                    <div class="fs-2 text-info fw-semibold">Izin Diambil ({{ date('Y') }})</div>
                                    <div class="fs-5 fw-bold text-info" id="rel-izin-taken">0x</div>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark mb-2">Riwayat Pengajuan Cuti</h6>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-sm w-100" id="table-cuti-relasi-list">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID Cuti</th>
                                        <th>Jenis Cuti</th>
                                        <th>Tanggal</th>
                                        <th class="text-center">Durasi</th>
                                        <th class="text-center">Status</th>
                                        <th>Diproses Oleh</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                        <h6 class="fw-bold text-dark mb-2">Riwayat Pengajuan Izin</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm w-100" id="table-izin-relasi-list">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID Izin</th>
                                        <th>Jenis Izin</th>
                                        <th>Tanggal &amp; Jam</th>
                                        <th>Alasan</th>
                                        <th class="text-center">Status</th>
                                        <th>Diproses Oleh</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Select2 JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- DataTables Core & Bootstrap 5 Integration JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<!-- DataTables Responsive JS CDN -->
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Matikan Focus Trap bawaan Bootstrap pada #modal-detail secara eksplisit
        const modalDetailEl = document.getElementById('modal-detail');
        if (modalDetailEl) {
            modalDetailEl.addEventListener('shown.bs.modal', function () {
                const modalInstance = bootstrap.Modal.getInstance(modalDetailEl);
                if (modalInstance && modalInstance._focustrap) {
                    modalInstance._focustrap.deactivate();
                }
            });
        }

        let chartGender, chartNikah, chartAnak, chartPendidikan, chartJabfung, chartCutiIzinBulanan, chartCutiIzinJenis;

        // Fungsi Helper Mengambil Semua Parameter Filter Aktif
        function getFilterParams() {
            return {
                jabfung: $('#filter_jabfung').val(),
                pendidikan: $('#filter_pendidikan').val(),
                gender: $('#filter_gender').val(),
                status_nikah: $('#filter_status_nikah').val(),
                jumlah_anak: $('#filter_jumlah_anak').val(),
                status_pegawai: $('#filter_status_pegawai').val(),
                homebase: $('#filter_homebase').val(),
                type: $('#filter_type').val(),             // BARU
                start_date: $('#filter_start_date').val(), // BARU
                end_date: $('#filter_end_date').val()      // BARU
            };
        }

        // Fungsi Update Badge Jumlah Filter Aktif
        function updateFilterBadge() {
            let params = getFilterParams();
            let activeCount = Object.values(params).filter(val => val !== '' && val !== null).length;
            if (activeCount > 0) {
                $('#badge-active-filter').text(activeCount).removeClass('d-none');
            } else {
                $('#badge-active-filter').addClass('d-none');
            }
        }
        
        // Fungsi untuk Memuat Daftar Ulang Tahun Minggu Ini
        function loadBirthdayWidget(karyawanList) {
            let today = new Date();
            today.setHours(0, 0, 0, 0);

            let nextWeek = new Date();
            nextWeek.setDate(today.getDate() + 7);
            nextWeek.setHours(23, 59, 59, 999);

            let birthdayList = [];

            karyawanList.forEach(emp => {
                if (!emp.tanggal_lahir) return;

                let bDate = new Date(emp.tanggal_lahir);
                let currentYearBirthday = new Date(today.getFullYear(), bDate.getMonth(), bDate.getDate());

                if (currentYearBirthday < today) {
                    currentYearBirthday.setFullYear(today.getFullYear() + 1);
                }

                if (currentYearBirthday >= today && currentYearBirthday <= nextWeek) {
                    let diffTime = currentYearBirthday - today;
                    let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    birthdayList.push({
                        ...emp,
                        diffDays: diffDays,
                        formattedDate: bDate.toLocaleDateString('id-ID', { day: 'numeric', month: 'long' })
                    });
                }
            });

            birthdayList.sort((a, b) => a.diffDays - b.diffDays);

            $('#count-birthday').text(`${birthdayList.length} Orang`);

            let html = '';
            if (birthdayList.length > 0) {
                birthdayList.forEach(emp => {
                    let fullName = `${emp.first_name} ${emp.last_name || ''}`.trim();
                    let avatar = `https://ui-avatars.com/api/?name=${encodeURIComponent(fullName)}&background=ff4d4f&color=fff`;
                    
                    let statusLabel = '';
                    if (emp.diffDays === 0) {
                        statusLabel = `<span class="badge bg-danger text-white fw-bold animate-pulse">Hari Ini! 🎂</span>`;
                    } else if (emp.diffDays === 1) {
                        statusLabel = `<span class="badge bg-warning text-dark fw-semibold">Besok</span>`;
                    } else {
                        statusLabel = `<span class="badge bg-secondary-subtle text-secondary">Dalam ${emp.diffDays} hari</span>`;
                    }

                    let waButton = '';
                    if (emp.phone) {
                        let cleanPhone = emp.phone.replace(/\D/g, '');
                        if (cleanPhone.startsWith('0')) cleanPhone = '62' + cleanPhone.slice(1);
                        let waText = encodeURIComponent(`Halo ${fullName}, selamat ulang tahun ya! Semoga panjang umur, sehat selalu, dan sukses selalu. 🎉`);
                        waButton = `<a href="https://wa.me/${cleanPhone}?text=${waText}" target="_blank" class="btn btn-sm btn-success-subtle text-success py-1 px-2" title="Kirim Ucapan WA">
                            <i class="ti ti-brand-whatsapp fs-4"></i>
                        </a>`;
                    }

                    html += `
                    <div class="col-md-4 col-lg-3">
                        <div class="p-3 bg-white rounded-3 border shadow-2xs d-flex align-items-center justify-content-between h-100">
                            <div class="d-flex align-items-center gap-3 overflow-hidden">
                                <img src="${avatar}" class="rounded-circle flex-shrink-0" width="42" height="42" />
                                <div class="text-truncate">
                                    <h6 class="fs-3 fw-semibold mb-0 text-dark text-truncate">${fullName}</h6>
                                    <span class="d-block fs-2 text-muted">${emp.formattedDate}</span>
                                    <div class="mt-1">${statusLabel}</div>
                                </div>
                            </div>
                            ${waButton}
                        </div>
                    </div>`;
                });
            } else {
                html = `
                <div class="col-12 text-center text-muted py-3">
                    <p class="mb-0 fs-3">Tidak ada pegawai yang berulang tahun dalam 7 hari ke depan.</p>
                </div>`;
            }

            $('#container-birthday-list').html(html);
        }
        
        // Fungsi Memuat Widget & Grafik Statistik (Menerima Parameter Filter)
        function loadStatistik() {
            $.ajax({
                url: "{{ route('kepegawaian.karyawan.statistik') }}",
                type: "GET",
                data: getFilterParams(),
                success: function(res) {
                    $('#widget-total-pegawai').text(res.total_pegawai);
                    $('#widget-laki').text(res.gender.data[0] || 0);
                    $('#widget-perempuan').text(res.gender.data[1] || 0);

                    let totalMenikah = 0;
                    if (res.nikah && res.nikah.labels) {
                        res.nikah.labels.forEach((l, idx) => {
                            let labelLower = (l || '').toLowerCase();
                            if ((labelLower.includes('kawin') || labelLower.includes('menikah')) && !labelLower.includes('belum')) {
                                totalMenikah += (res.nikah.data[idx] || 0);
                            }
                        });
                    }
                    $('#widget-menikah').text(totalMenikah);

                    // 1. Chart Gender
                    if (chartGender) chartGender.destroy();
                    chartGender = new ApexCharts(document.querySelector("#chart-gender"), {
                        series: res.gender.data,
                        labels: res.gender.labels,
                        chart: { type: 'donut', height: 250 },
                        colors: ['#0085db', '#fb9778'],
                        dataLabels: { enabled: true },
                        noData: { text: 'Tidak ada data' }
                    });
                    chartGender.render();

                    // 2. Chart Nikah
                    if (chartNikah) chartNikah.destroy();
                    chartNikah = new ApexCharts(document.querySelector("#chart-nikah"), {
                        series: res.nikah.data,
                        labels: res.nikah.labels,
                        chart: { type: 'pie', height: 250 },
                        colors: ['#49beff', '#13deb9', '#ffae1f', '#fa896b'],
                        noData: { text: 'Tidak ada data' }
                    });
                    chartNikah.render();

                    // 3. Chart Anak
                    if (chartAnak) chartAnak.destroy();
                    chartAnak = new ApexCharts(document.querySelector("#chart-anak"), {
                        series: res.anak.data,
                        labels: res.anak.labels,
                        chart: { type: 'donut', height: 250 },
                        colors: ['#5d87ff', '#49beff', '#13deb9', '#ffae1f'],
                        noData: { text: 'Tidak ada data' }
                    });
                    chartAnak.render();

                    // 4. Chart Pendidikan
                    if (chartPendidikan) chartPendidikan.destroy();
                    chartPendidikan = new ApexCharts(document.querySelector("#chart-pendidikan"), {
                        series: [{ name: 'Jumlah', data: res.pendidikan.data }],
                        chart: { type: 'bar', height: 300, toolbar: { show: false } },
                        xaxis: { categories: res.pendidikan.labels },
                        colors: ['#5d87ff'],
                        plotOptions: { bar: { borderRadius: 4, horizontal: false, columnWidth: '40%' } },
                        noData: { text: 'Tidak ada data' }
                    });
                    chartPendidikan.render();

                    // 5. Chart Jabfung
                    if (chartJabfung) chartJabfung.destroy();
                    chartJabfung = new ApexCharts(document.querySelector("#chart-jabfung"), {
                        series: [{ name: 'Jumlah', data: res.jabfung.data }],
                        chart: { type: 'bar', height: 300, toolbar: { show: false } },
                        xaxis: { categories: res.jabfung.labels },
                        colors: ['#13deb9'],
                        plotOptions: { bar: { borderRadius: 4, horizontal: true, barHeight: '50%' } },
                        noData: { text: 'Tidak ada data' }
                    });
                    chartJabfung.render();

                    // 6. Grafik Evaluasi Tren Bulanan Cuti & Izin
                    if (res.cuti_izin_evaluasi) {
                        const ev = res.cuti_izin_evaluasi;
                        $('#eval-year-label').text(ev.tahun || new Date().getFullYear());
                        $('#eval-badge-cuti').text(`Cuti: ${ev.total_cuti_kali || 0}x (${ev.total_cuti_hari || 0} hr)`);
                        $('#eval-badge-izin').text(`Izin: ${ev.total_izin_kali || 0}x`);

                        if (chartCutiIzinBulanan) chartCutiIzinBulanan.destroy();
                        chartCutiIzinBulanan = new ApexCharts(document.querySelector("#chart-cuti-izin-bulanan"), {
                            series: [
                                { name: 'Pengajuan Cuti (Kali)', data: ev.cuti_bulanan_kali || [] },
                                { name: 'Hari Cuti', data: ev.cuti_bulanan_hari || [] },
                                { name: 'Pengajuan Izin (Kali)', data: ev.izin_bulanan_kali || [] }
                            ],
                            chart: { type: 'bar', height: 310, toolbar: { show: false } },
                            plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
                            dataLabels: { enabled: false },
                            xaxis: { categories: ev.bulan_labels || [] },
                            colors: ['#5d87ff', '#ffae1f', '#49beff'],
                            legend: { position: 'top' },
                            noData: { text: 'Belum ada data cuti & izin' }
                        });
                        chartCutiIzinBulanan.render();

                        if (chartCutiIzinJenis) chartCutiIzinJenis.destroy();
                        chartCutiIzinJenis = new ApexCharts(document.querySelector("#chart-cuti-izin-jenis"), {
                            series: [{ name: 'Jumlah Pengajuan', data: ev.jenis_data || [] }],
                            chart: { type: 'bar', height: 310, toolbar: { show: false } },
                            plotOptions: { bar: { borderRadius: 4, horizontal: true, barHeight: '55%' } },
                            xaxis: { categories: ev.jenis_labels || [] },
                            colors: ['#fa896b'],
                            dataLabels: { enabled: true },
                            noData: { text: 'Belum ada data pengajuan' }
                        });
                        chartCutiIzinJenis.render();
                    }
                }
            });
        }
        
        loadStatistik();
        
        $('#input_unit_kerja_id').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#modal-karyawan'),
            placeholder: "Pilih Unit Kerja...", 
            width: '100%'
        });

        function loadUnitKerjaOptions(selectedUnitId = '') {
            $.ajax({
                url: "{{ route('kepegawaian.unit_kerja.data') }}",
                type: "GET",
                success: function(res) {
                    let select = $('#input_unit_kerja_id');
                    select.empty().append('<option value="">Pilih Unit Kerja...</option>');

                    let units = res.data || res;
                    if (units && units.length > 0) {
                        units.forEach(unit => {
                            let option = new Option(unit.nama_unit, unit.id, false, false);
                            select.append(option);
                        });
                    }
                    select.val(selectedUnitId).trigger('change');
                }
            });
        }
        
        let selectedKaryawanIds = [];

        var table = $('#karyawan_table').DataTable({
            autoWidth: false,
            processing: true,
            serverSide: false,
            pagingType: "simple_numbers",
            responsive: {
                details: {
                    type: 'column',
                    target: 0
                }
            },
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "Semua"]
            ],
            ajax: {
                url: "{{ route('kepegawaian.karyawan.data') }}",
                type: "GET",
                data: function(d) {
                    return $.extend({}, d, getFilterParams());
                },
                dataSrc: function(res) {
                    loadBirthdayWidget(res.data);
                    return res.data;
                }
            },
            dom: '<"d-flex flex-wrap justify-content-between align-items-center mb-3"Bf>rt<"d-flex flex-wrap justify-content-between align-items-center mt-3"ip>',
            buttons: [
                { extend: 'pageLength', className: 'btn btn-outline-secondary btn-sm shadow-none me-2' },
                { extend: 'colvis', text: '<i class="ti ti-layout-columns me-1"></i> Kolom', className: 'btn btn-outline-secondary btn-sm shadow-none' }
            ],
            columns: [
                // 0. Tombol Plus (+)
                { data: null, defaultContent: '', className: 'dtr-control', orderable: false, searchable: false, width: '25px' },
                // 1. Checkbox Massal
                { 
                    data: 'id', 
                    orderable: false, 
                    searchable: false, 
                    className: 'text-center',
                    render: function(data) {
                        return `<input type="checkbox" class="form-check-input check-item cursor-pointer shadow-sm" value="${data}">`;
                    }
                },
                // 2. Karyawan (Dilengkapi Indikator Klaim Akun User)
                {
                    data: null,
                    render: function(data) {
                        let fullName = `${data.first_name} ${data.last_name || ''}`.trim();
                        let avatar = `https://ui-avatars.com/api/?name=${encodeURIComponent(fullName)}&background=0085db&color=fff`;
                        
                        let isBirthday = false;
                        if (data.tanggal_lahir) {
                            let today = new Date();
                            let bDay = new Date(data.tanggal_lahir);
                            if (today.getDate() === bDay.getDate() && today.getMonth() === bDay.getMonth()) {
                                isBirthday = true;
                            }
                        }
                        let birthdayBadge = isBirthday
                            ? `<span class="badge badge-birthday rounded-pill ms-1 fs-1" title="Ulang Tahun Hari Ini!"><i class="ti ti-cake me-1"></i>Ulang Tahun 🎉</span>`
                            : '';

                        // Indikator Status Klaim Akun User
                        let claimBadge = '';
                        if (data.user_id_login) {
                            let claimedEmail = (data.user && data.user.email) ? data.user.email : `User ID #${data.user_id_login}`;
                            claimBadge = `
                                <div class="mt-1">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fs-1 fw-semibold" title="Akun login tertaut">
                                        <i class="ti ti-user-check me-1"></i>Diklaim: ${claimedEmail}
                                    </span>
                                </div>`;
                        } else {
                            claimBadge = `
                                <div class="mt-1">
                                    <span class="badge bg-light text-muted border rounded-pill fs-1">
                                        <i class="ti ti-user-off me-1"></i>Belum diklaim
                                    </span>
                                </div>`;
                        }

                        let infoExtra = `<div class="small text-muted mt-1">NIDN: ${data.nidn || '-'} | NUPTK: ${data.nuptk || '-'}</div>`;

                        return `
                            <div class="d-flex align-items-start">
                                <img src="${avatar}" class="rounded-circle me-3 mt-1" width="35" height="35" />
                                <div>
                                    <h6 class="fs-3 fw-semibold mb-0">${fullName} ${birthdayBadge}</h6>
                                    <span class="fw-normal fs-2 text-muted d-block">${data.email || '-'}</span>
                                    ${claimBadge}
                                    ${infoExtra}
                                </div>
                            </div>`;
                    }
                },
                // 3. ID User
                { data: 'id_user', className: 'none', render: val => val ? `<code>${val}</code>` : '<span class="text-muted">-</span>' },
                // 4. Jabatan
                { data: 'jabatan', className: 'none', render: val => val ? `<span class="fw-semibold">${val}</span>` : '<span class="text-muted">-</span>' },
                // 5. Jabatan Fungsional
                {
                    data: null, className: 'none', title: 'Jabatan Fungsional',
                    render: function(data, type, row) {
                        if (row.riwayat_jabatan_fungsional && row.riwayat_jabatan_fungsional.length > 0) {
                            let listAktif = row.riwayat_jabatan_fungsional.filter(j => j.is_aktif == 1 || j.is_aktif === true);
                            let poolJabfung = listAktif.length > 0 ? listAktif : row.riwayat_jabatan_fungsional;
                            let sortedJabfung = [...poolJabfung].sort((a, b) => {
                                let kA = a.jabatan_fungsional ? (parseInt(a.jabatan_fungsional.angka_kredit) || 0) : 0;
                                let kB = b.jabatan_fungsional ? (parseInt(b.jabatan_fungsional.angka_kredit) || 0) : 0;
                                if (kA !== kB) return kB - kA;
                                return new Date(b.tanggal_sk || 0) - new Date(a.tanggal_sk || 0);
                            });
                            let tgt = sortedJabfung[0];
                            if (tgt && tgt.jabatan_fungsional) {
                                let nama = tgt.jabatan_fungsional.nama_jabatan_fungsional || tgt.jabatan_fungsional.nama_jabatan || tgt.jabatan_fungsional.kode;
                                let kb = tgt.jabatan_fungsional.angka_kredit ? `<span class="badge bg-secondary-subtle text-secondary ms-1">AK: ${tgt.jabatan_fungsional.angka_kredit}</span>` : '';
                                return `<span class="badge bg-info-subtle text-info fw-semibold">${nama}</span> ${kb}`;
                            }
                        }
                        return '<span class="text-muted">-</span>';
                    }
                },
                // 6. Pendidikan Terakhir
                {
                    data: null, className: 'none', title: 'Pendidikan Terakhir',
                    render: function(data, type, row) {
                        if (row.pendidikans && row.pendidikans.length > 0) {
                            const bot = { 's3':10, 's2':9, 's1':8, 'd4':7, 'profesi':6, 'd3':5, 'd2':4, 'd1':3, 'sma':2, 'smk':2, 'ma':2, 'smp':1, 'mts':1, 'sd':0, 'mi':0 };
                            let sortP = [...row.pendidikans].sort((a, b) => {
                                let sA = bot[(a.jenjang || '').trim().toLowerCase()] ?? -1;
                                let sB = bot[(b.jenjang || '').trim().toLowerCase()] ?? -1;
                                if (sA !== sB) return sB - sA;
                                return (parseInt(b.tahun_lulus) || 0) - (parseInt(a.tahun_lulus) || 0);
                            });
                            let p = sortP[0];
                            let jur = (p.jurusan && p.jurusan !== '-') ? ` (${p.jurusan})` : '';
                            return `<strong>${p.jenjang}</strong> - ${p.nama_institusi}${jur}`;
                        }
                        return '<span class="text-muted">-</span>';
                    }
                },
                // 7. Unit Kerja
                {
                    data: 'unit_kerja', className: 'none',
                    render: function(val, type, row) {
                        let unitName = row.unit_kerja ? row.unit_kerja.nama_unit : (val || '-');
                        return unitName !== '-' ? `<span class="badge bg-primary-subtle text-primary fw-semibold fs-2">${unitName}</span>` : '<span class="text-muted">-</span>';
                    }
                },
                // 8. Masa Kerja
                {
                    data: 'tanggal_masuk',
                    render: function(val) {
                        if (!val) return '<span class="text-muted">-</span>';
                        let start = new Date(val), now = new Date();
                        let years = now.getFullYear() - start.getFullYear();
                        let months = now.getMonth() - start.getMonth();
                        if (months < 0 || (months === 0 && now.getDate() < start.getDate())) { years--; months += 12; }
                        if (now.getDate() < start.getDate()) { months--; }
                        let text = [];
                        if (years > 0) text.push(`${years} thn`);
                        if (months > 0 || years === 0) text.push(`${months} bln`);
                        return `<span class="fw-semibold text-dark">${text.join(' ')}</span>`;
                    }
                },
                {
                    data: 'rekap_kehadiran',
                    render: function(val, type, row) {
                        if (!val) return '<span class="text-muted">-</span>';
                        let persenVisual = Math.min(Math.max(val.persentase_hadir || 0, 0), 100);
                        let r = 18;
                        let k = 2 * Math.PI * r;
                        let offset = k - (persenVisual / 100) * k;
                        let color = val.persentase_hadir >= 80 ? '#13deb9' : (val.persentase_hadir >= 50 ? '#ffae1f' : '#fa896b');
                
                        let fullName = `${row.first_name} ${row.last_name || ''}`.trim();
                        let encodedRekap = encodeURIComponent(JSON.stringify(val));
                
                        return `
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="position-relative d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                    <svg width="44" height="44" viewBox="0 0 44 44" style="transform: rotate(-90deg);">
                                        <circle cx="22" cy="22" r="${r}" fill="transparent" stroke="#eef2ff" stroke-width="4"></circle>
                                        <circle cx="22" cy="22" r="${r}" fill="transparent" stroke="${color}" stroke-width="4" stroke-linecap="round"
                                            stroke-dasharray="${k.toFixed(2)}" stroke-dashoffset="${offset.toFixed(2)}"></circle>
                                    </svg>
                                    <span class="position-absolute fw-bold text-dark" style="font-size: 10px;">${Math.round(val.persentase_hadir)}%</span>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark fs-2">${val.format_jam_kerja}</div>
                                    <span class="text-muted" style="font-size: 11px;">
                                        ${val.hari_hadir}/${val.hari_kerja} Hari &bull; Target ${val.target_jam_periode} Jam
                                    </span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-light-primary text-primary px-2 py-1 btn-detail-absensi"
                                data-name="${fullName}"
                                data-userid="${row.user_id || '-'}"
                                data-rekap="${encodedRekap}"
                                title="Lihat Rincian Log Absensi">
                                <i class="ti ti-eye fs-4"></i>
                            </button>
                        </div>`;
                    }
                },
                // 9. Rekap Cuti & Izin (Tahun Berjalan)
                {
                    data: 'rekap_cuti_izin',
                    render: function(val) {
                        if (!val) return '<span class="text-muted">-</span>';
                        const sisaColor = val.sisa_kuota_cuti <= 2 ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success';
                        const tambahanBadge = val.cuti_tambahan_kali > 0
                            ? `<span class="badge bg-warning-subtle text-warning fs-1">Tambahan: ${val.cuti_tambahan_kali}x (${val.cuti_tambahan_hari} hr)</span>`
                            : '';
                        return `
                            <div class="d-flex flex-column gap-1">
                                <div class="fs-2">
                                    <span class="badge bg-primary-subtle text-primary fw-semibold">Cuti: ${val.total_cuti_kali}x (${val.total_cuti_hari} hr)</span>
                                    <span class="badge ${sisaColor} fw-semibold">Sisa: ${val.sisa_kuota_cuti}/${val.kuota_tahunan} hr</span>
                                </div>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge bg-info-subtle text-info fw-semibold fs-1">Izin: ${val.total_izin_kali}x</span>
                                    ${tambahanBadge}
                                </div>
                            </div>`;
                    }
                },
                // 10. Tipe & Homebase
                {
                    data: null,
                    render: function(data) {
                        let typeVal = data.type || '';
                        let homebaseVal = data.homebase || 'internal';
                        let typeClass = 'bg-light text-muted';
                        if(typeVal === 'Tendik') typeClass = 'bg-info-subtle text-info border-info fw-bold';
                        else if(typeVal === 'Dosen tetap') typeClass = 'bg-primary-subtle text-primary border-primary fw-bold';
                        else if(typeVal === 'Dosen LB') typeClass = 'bg-warning-subtle text-warning border-warning fw-bold';
                        else if(typeVal === 'Outsourcing') typeClass = 'bg-secondary-subtle text-secondary border-secondary fw-bold';
                        let hbClass = homebaseVal === 'external' ? 'bg-danger-subtle text-danger border-danger fw-bold' : 'bg-success-subtle text-success border-success fw-bold';
                        
                        return `
                        <div class="d-flex flex-column gap-2">
                            <select class="form-select form-select-sm inline-update ${typeClass}" data-id="${data.id}" data-field="type">
                                <option value="" ${typeVal === '' ? 'selected' : ''}>-- Pilih Tipe --</option>
                                <option value="Tendik" ${typeVal === 'Tendik' ? 'selected' : ''}>Tendik</option>
                                <option value="Dosen tetap" ${typeVal === 'Dosen tetap' ? 'selected' : ''}>Dosen Tetap</option>
                                <option value="Dosen LB" ${typeVal === 'Dosen LB' ? 'selected' : ''}>Dosen LB</option>
                                <option value="Outsourcing" ${typeVal === 'Outsourcing' ? 'selected' : ''}>Outsourcing</option>
                            </select>
                            <select class="form-select form-select-sm inline-update ${hbClass}" data-id="${data.id}" data-field="homebase">
                                <option value="internal" ${homebaseVal === 'internal' ? 'selected' : ''}>Internal</option>
                                <option value="external" ${homebaseVal === 'external' ? 'selected' : ''}>External</option>
                            </select>
                        </div>`;
                    }
                },
                // 10. Telepon
                { data: 'phone', className: 'none', render: val => val || '<span class="text-muted">-</span>' },
                // 11. Status
                {
                    data: 'status_pegawai',
                    render: function(data, type, row) {
                        let st = row.status_pegawai || '';
                        let stClass = 'bg-light text-muted border-light';
                        if(st === 'tetap') stClass = 'bg-success-subtle text-success border-success fw-bold';
                        else if(st === 'kontrak') stClass = 'bg-primary-subtle text-primary border-primary fw-bold';
                        else if(st === 'prakaryawan') stClass = 'bg-warning-subtle text-warning border-warning fw-bold';
                        else if(st === 'magang') stClass = 'bg-info-subtle text-info border-info fw-bold';
                        else if(st === 'non aktif') stClass = 'bg-danger-subtle text-danger border-danger fw-bold';
                        else if(st === 'dosen lb') stClass = 'bg-info-subtle text-info border-info fw-bold';

                        return `
                        <select class="form-select form-select-sm inline-update ${stClass}" data-id="${row.id}" data-field="status_pegawai">
                            <option value="magang" ${st === 'magang' ? 'selected' : ''}>Magang</option>
                            <option value="prakaryawan" ${st === 'prakaryawan' ? 'selected' : ''}>Prakaryawan</option>
                            <option value="kontrak" ${st === 'kontrak' ? 'selected' : ''}>Kontrak</option>
                            <option value="tetap" ${st === 'tetap' ? 'selected' : ''}>Tetap</option>
                            <option value="dosen lb" ${st === 'dosen lb' ? 'selected' : ''}>Dosen LB</option>
                            <option value="non aktif" ${st === 'non aktif' ? 'selected' : ''}>Non Aktif</option>
                        </select>`;
                    }
                },
                // 12. Aksi
                {
                    data: null, orderable: false, searchable: false, className: 'text-center',
                    render: function(data) {
                        let rowJson = encodeURIComponent(JSON.stringify(data));
                        let fullName = `${data.first_name} ${data.last_name || ''}`.trim();
                        
                        // Tombol khusus jika karyawan sudah tertaut dengan akun user
                        let unlinkBtn = '';
                        if (data.user_id_login) {
                            let linkedEmail = (data.user && data.user.email) ? data.user.email : `User ID #${data.user_id_login}`;
                            unlinkBtn = `
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 text-warning btn-unlink-user" 
                                        data-id="${data.id}" 
                                        data-name="${fullName}" 
                                        data-email="${linkedEmail}">
                                        <i class="fs-4 ti ti-unlink"></i> Batalkan Tautan User
                                    </button>
                                </li>`;
                        }
                
                        return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><button type="button" class="dropdown-item d-flex align-items-center gap-2 btn-detail" data-id="${data.id}" data-name="${fullName}"><i class="fs-4 ti ti-eye"></i> Detail & Relasi</button></li>
                                <li><button type="button" class="dropdown-item d-flex align-items-center gap-2 btn-edit" data-json="${rowJson}"><i class="fs-4 ti ti-edit"></i> Edit</button></li>
                                ${unlinkBtn}
                                <li><hr class="dropdown-divider"></li>
                                <li><button type="button" class="dropdown-item d-flex align-items-center gap-2 text-danger btn-delete" data-id="${data.id}"><i class="fs-4 ti ti-trash"></i> Hapus</button></li>
                            </ul>
                        </div>`;
                    }
                }
            ],
            language: { search: "", searchPlaceholder: "Cari karyawan...", lengthMenu: "_MENU_" }
        });

        // Konfigurasi SweetAlert2 khusus untuk Toast
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });

        // EVENT LISTENER: KETIKA DROPDOWN FILTER BERUBAH -> RELOAD TABEL, CHART & WIDGET
        $('.filter-input').on('change', function() {
            updateFilterBadge();
            table.ajax.reload(null, true);
            loadStatistik();
        });

        // Export Excel sesuai filter aktif (termasuk Tipe Karyawan & Rentang Tanggal)
        $('#btn-export-excel').on('click', function() {
            let queryString = $.param(getFilterParams());
            window.location.href = "{{ route('kepegawaian.karyawan.export') }}?" + queryString;
        });
        
        // Reset Filter (kembalikan tanggal ke awal & akhir minggu ini)
        $('#btn-reset-filter').on('click', function() {
            $('select.filter-input').val('');
            $('#filter_start_date').val("{{ \Carbon\Carbon::now()->startOfWeek()->format('Y-m-d') }}");
            $('#filter_end_date').val("{{ \Carbon\Carbon::now()->endOfWeek()->format('Y-m-d') }}");
            updateFilterBadge();
            table.ajax.reload(null, true);
            loadStatistik();
        });
        
        // KEMBALIKAN STATUS CHECKBOX SAAT GANTI HALAMAN
        table.on('draw', function() {
            $('.check-item').each(function() {
                if (selectedKaryawanIds.includes($(this).val())) {
                    $(this).prop('checked', true);
                }
            });
            let allChecked = $('.check-item').length > 0 && $('.check-item:not(:checked)').length === 0;
            $('#check-all').prop('checked', allChecked);
        });

        // PERBARUI VISIBILITAS TOMBOL HAPUS MASSAL
        function updateMassDeleteButton() {
            if (selectedKaryawanIds.length > 0) {
                $('#count-selected').text(selectedKaryawanIds.length);
                $('#btn-delete-massal').removeClass('d-none').addClass('d-flex');
            } else {
                $('#btn-delete-massal').removeClass('d-flex').addClass('d-none');
            }
        }

        // EVENT LISTENER: CEK SATUAN
        $(document).on('change', '.check-item', function() {
            let id = $(this).val();
            if ($(this).is(':checked')) {
                if (!selectedKaryawanIds.includes(id)) selectedKaryawanIds.push(id);
            } else {
                selectedKaryawanIds = selectedKaryawanIds.filter(item => item !== id);
                $('#check-all').prop('checked', false);
            }
            updateMassDeleteButton();
        });

        // EVENT LISTENER: CEK SEMUA (DI HALAMAN SAAT INI)
        $(document).on('change', '#check-all', function() {
            let isChecked = $(this).is(':checked');
            $('.check-item').each(function() {
                $(this).prop('checked', isChecked).trigger('change');
            });
        });
        
        // Event Klik Tombol Detail Log Absensi
        $(document).on('click', '.btn-detail-absensi', function() {
            let nama   = $(this).data('name');
            let userId = $(this).data('userid');
            let rekap  = JSON.parse(decodeURIComponent($(this).data('rekap')));
            let start  = $('#filter_start_date').val();
            let end    = $('#filter_end_date').val();
        
            $('#absensi-detail-subtitle').text(`${nama} (User ID: ${userId}) | Periode: ${start} s/d ${end}`);
            $('#absensi-summary-durasi').text(rekap.format_jam_kerja);
            $('#absensi-summary-hari').text(`${rekap.hari_hadir} / ${rekap.hari_kerja} Hari`);
            $('#absensi-summary-persen').text(`${rekap.persentase_hadir}% (Target ${rekap.target_jam_periode} Jam)`);
        
            let html = '';
            if (rekap.rincian && rekap.rincian.length > 0) {
                rekap.rincian.forEach(item => {
                    let badgeLogs = item.semua_tap.map(t => 
                        `<span class="badge bg-light text-dark border me-1 mb-1">${t.jam} <small class="text-muted">[${t.type_absen}]</small></span>`
                    ).join('');
        
                    let durasiBadge = item.menit > 0 
                        ? `<span class="badge bg-success-subtle text-success fw-bold">${item.durasi}</span>`
                        : `<span class="badge bg-danger-subtle text-danger">${item.durasi}</span><div class="text-danger" style="font-size:10px;">${item.keterangan}</div>`;
        
                    html += `
                    <tr>
                        <td class="fw-semibold">${item.tanggal}</td>
                        <td>${item.tap_masuk}</td>
                        <td>${item.tap_keluar}</td>
                        <td>${durasiBadge}</td>
                        <td>${badgeLogs}</td>
                    </tr>`;
                });
            } else {
                html = `<tr><td colspan="5" class="text-center py-3 text-muted fst-italic">Tidak ada data tap absensi di tabel <code>absensis</code> untuk User ID <b>${userId}</b> pada rentang tanggal tersebut.</td></tr>`;
            }
        
            $('#tbody-detail-absensi').html(html);
            $('#modal-detail-absensi').modal('show');
        });

        // EVENT LISTENER: EKSEKUSI HAPUS MASSAL (AJAX ASYNCHRONOUS LOOP)
        $('#btn-delete-massal').click(function() {
            if (selectedKaryawanIds.length === 0) return;

            Swal.fire({
                title: 'Konfirmasi Hapus Massal',
                text: `Anda akan menghapus ${selectedKaryawanIds.length} karyawan beserta seluruh data relasinya secara permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Semua!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    let total = selectedKaryawanIds.length;
                    let successCount = 0;
                    let failCount = 0;

                    Swal.fire({
                        title: 'Memproses Penghapusan...',
                        html: `
                            <div class="progress mt-3 border bg-light" style="height: 25px; border-radius: 8px;">
                                <div id="mass-delete-progress" class="progress-bar progress-bar-striped progress-bar-animated bg-danger fw-bold" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                            </div>
                            <div class="mt-2 fw-semibold text-muted"><span id="mass-delete-text">0</span> dari ${total} data diproses</div>
                        `,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    });

                    for (let i = 0; i < total; i++) {
                        let id = selectedKaryawanIds[i];
                        let urlDelete = "{{ route('kepegawaian.karyawan.destroy', ':id') }}".replace(':id', id);
                        
                        try {
                            await $.ajax({
                                url: urlDelete,
                                type: "DELETE",
                                headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" }
                            });
                            successCount++;
                        } catch (err) {
                            failCount++;
                        }

                        let percent = Math.round(((i + 1) / total) * 100);
                        $('#mass-delete-progress').css('width', percent + '%').text(percent + '%');
                        $('#mass-delete-text').text(i + 1);
                    }

                    selectedKaryawanIds = [];
                    updateMassDeleteButton();
                    $('#check-all').prop('checked', false);
                    table.ajax.reload(null, false);
                    loadStatistik();

                    Swal.fire({
                        title: 'Selesai!',
                        html: `<b>${successCount}</b> data berhasil dihapus.<br><b>${failCount}</b> data gagal dihapus.`,
                        icon: successCount > 0 ? 'success' : 'warning',
                        confirmButtonText: 'Tutup'
                    });
                }
            });
        });

        // Recalculate Responsive saat resize window
        $(window).on('resize', function () {
            table.columns.adjust().responsive.recalc();
        });

        // EVENT LISTENER UNTUK INLINE UPDATE DROPDOWN VIA AJAX
        $(document).on('change', '.inline-update', function() {
            let selectElem = $(this);
            let karyawanId = selectElem.data('id');
            let fieldName  = selectElem.data('field');
            let newValue   = selectElem.val();

            selectElem.prop('disabled', true);

            $.ajax({
                url: "{{ route('kepegawaian.karyawan.update_field', ':id') }}".replace(':id', karyawanId),
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    field: fieldName,
                    value: newValue
                },
                success: function(res) {
                    selectElem.prop('disabled', false);
                    Toast.fire({
                        icon: 'success',
                        title: res.message || 'Data berhasil diperbarui!'
                    });
                    loadStatistik(); 
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    selectElem.prop('disabled', false);
                    let errorMsg = 'Tidak dapat memperbarui data.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Toast.fire({
                        icon: 'error',
                        title: errorMsg
                    });
                }
            });
        });

        // 1. Tombol Sinkronisasi API Lama
        $('#btn-sync').click(function() {
            let btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyinkronkan...');

            $.ajax({
                url: "{{ route('kepegawaian.karyawan.sync') }}",
                type: "GET",
                success: function(res) {
                    Swal.fire({ title: 'Berhasil!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                    table.ajax.reload(null, false);
                    loadStatistik();
                    btn.prop('disabled', false).html('<i class="ti ti-refresh fs-4"></i> <span>Sinkronisasi API Lama</span>');
                },
                error: function() {
                    Swal.fire('Gagal', 'Terjadi kesalahan saat menyinkronkan data.', 'error');
                    btn.prop('disabled', false).html('<i class="ti ti-refresh fs-4"></i> <span>Sinkronisasi API Lama</span>');
                }
            });
        });

        // 2. Tombol Tambah Karyawan
        $('#btn-add').click(function() {
            $('#form-karyawan')[0].reset();
            $('#modal-title').text('Tambah Karyawan');
            $('#input_user_id').val('usr-' + Date.now());
            $('#input_unit_kerja_id').val(null).trigger('change');
            loadUnitKerjaOptions('');
            $('#modal-karyawan').modal('show');
        });

        // 3. Tombol Edit Karyawan
        $(document).on('click', '.btn-edit', function() {
            let rawData = $(this).data('json');
            let data = JSON.parse(decodeURIComponent(rawData));
            
            $('#modal-title').text('Edit Karyawan: ' + data.first_name);
            $('#input_user_id').val(data.user_id);
            $('#input_id_user').val(data.id_user || '');
            $('#input_first_name').val(data.first_name);
            $('#input_last_name').val(data.last_name || '');
            $('#input_gender').val(data.gender || '');
            $('#input_tempat_lahir').val(data.tempat_lahir || '');
            $('#input_tanggal_lahir').val(data.tanggal_lahir || '');
            $('#input_alamat').val(data.alamat || '');
            $('#input_tanggal_masuk').val(data.tanggal_masuk || '');
            $('#input_status_nikah').val(data.status_nikah || '');
            $('#input_email').val(data.email || '');
            $('#input_phone').val(data.phone || '');
            $('#input_nip_mesin').val(data.nip_mesin || '');
            $('#input_jabatan').val(data.jabatan || '');
            $('#input_status_pegawai').val(data.status_pegawai || '');
            $('#input_nidn').val(data.nidn || '');
            $('#input_nuptk').val(data.nuptk || '');
            
            loadUnitKerjaOptions(data.unit_kerja_id || '');
            $('#modal-karyawan').modal('show');
        });

        // 4. Submit Form Simpan / Update
        $('#form-karyawan').submit(function(e) {
            e.preventDefault();
            let btnSave = $('#btn-save');
            btnSave.prop('disabled', true).text('Menyimpan...');

            $.ajax({
                url: "{{ route('kepegawaian.karyawan.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $('#modal-karyawan').modal('hide');
                    Swal.fire({ title: 'Berhasil!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                    table.ajax.reload(null, false);
                    loadStatistik();
                },
                error: function(xhr) {
                    let msg = 'Terjadi kesalahan pada sistem.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        msg = Object.values(xhr.responseJSON.errors).map(err => err.join('<br>')).join('<br>');
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire({ title: 'Gagal', html: msg, icon: 'error' });
                },
                complete: function() {
                    btnSave.prop('disabled', false).text('Simpan Data');
                }
            });
        });

        // 4b. Tombol Batalkan Tautan User (Unlink)
        $(document).on('click', '.btn-unlink-user', function() {
            let id    = $(this).data('id');
            let name  = $(this).data('name');
            let email = $(this).data('email');
            let url   = "{{ route('kepegawaian.karyawan.unlink_user', ':id') }}".replace(':id', id);

            let infoEmail = email ? `<br><small class="text-muted">Akun tertaut: <b>${email}</b></small>` : '';

            Swal.fire({
                title: 'Batalkan Tautan User?',
                html: `Anda akan memutus tautan akun login untuk <b>${name}</b>.${infoEmail}<br><br>Data karyawan tidak akan terhapus, namun akses login yang terhubung akan dilepas agar dapat diklaim ulang.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffae1f',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Putuskan Tautan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            Toast.fire({
                                icon: 'success',
                                title: res.message || 'Tautan user berhasil dibatalkan!'
                            });
                            table.ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            let msg = (xhr.responseJSON && xhr.responseJSON.message)
                                ? xhr.responseJSON.message
                                : 'Gagal membatalkan tautan user.';
                            Swal.fire('Gagal', msg, 'error');
                        }
                    });
                }
            });
        });

        // 5. Tombol Hapus Karyawan 
        $(document).on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            let urlDelete = "{{ route('kepegawaian.karyawan.destroy', ':id') }}".replace(':id', id);
        
            Swal.fire({
                title: 'Hapus Karyawan?',
                text: "Data karyawan beserta seluruh relasinya akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: urlDelete,
                        type: "DELETE",
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            Swal.fire({ title: 'Terhapus!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                            table.ajax.reload(null, false);
                            loadStatistik();
                        },
                        error: function(xhr) {
                            let msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menghapus data karyawan.';
                            Swal.fire('Gagal', msg, 'error');
                        }
                    });
                }
            });
        });

        // 6. Tombol Modal Detail & Relasi
        $(document).on('click', '.btn-detail', function() {
            let id = $(this).data('id');
            let name = $(this).data('name');

            $('#detail_karyawan_id').val(id);
            $('#detail-nama-karyawan').text(name);

            loadDetailData(id);
            $('#modal-detail').modal('show');
        });

        function loadDetailData(karyawanId) {
            let url = "{{ route('kepegawaian.karyawan.detail_relasi', ':id') }}".replace(':id', karyawanId);

            $('#table-pendidikan-list tbody').html('<tr><td colspan="5" class="text-center text-muted">Memuat data pendidikan...</td></tr>');
            $('#table-keluarga-list tbody').html('<tr><td colspan="5" class="text-center text-muted">Memuat data keluarga...</td></tr>');
            $('#table-jabfung-list tbody').html('<tr><td colspan="7" class="text-center text-muted">Memuat data jabatan fungsional...</td></tr>');
            $('#table-cuti-relasi-list tbody').html('<tr><td colspan="6" class="text-center text-muted">Memuat riwayat cuti...</td></tr>');
            $('#table-izin-relasi-list tbody').html('<tr><td colspan="6" class="text-center text-muted">Memuat riwayat izin...</td></tr>');

            $.ajax({
                url: url,
                type: "GET",
                success: function(res) {
                    let htmlPend = '';
                    if (res.pendidikan && res.pendidikan.length > 0) {
                        res.pendidikan.forEach(p => {
                            htmlPend += `
                            <tr>
                                <td><span class="badge bg-secondary-subtle text-secondary">${p.jenjang}</span></td>
                                <td>${p.nama_institusi}</td>
                                <td>${p.jurusan || '-'}</td>
                                <td>${p.tahun_lulus || '-'}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-light-danger text-danger btn-delete-pendidikan" data-id="${p.id}">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </td>
                            </tr>`;
                        });
                    } else {
                        htmlPend = '<tr><td colspan="5" class="text-center text-muted">Belum ada riwayat pendidikan.</td></tr>';
                    }
                    $('#table-pendidikan-list tbody').html(htmlPend);

                    let htmlKel = '';
                    if (res.keluarga && res.keluarga.length > 0) {
                        res.keluarga.forEach(k => {
                            htmlKel += `
                            <tr>
                                <td>${k.nama}</td>
                                <td><span class="badge bg-primary-subtle text-primary">${k.hubungan}</span></td>
                                <td>${k.pekerjaan || '-'}</td>
                                <td>${k.telepon || '-'}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-light-danger text-danger btn-delete-keluarga" data-id="${k.id}">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </td>
                            </tr>`;
                        });
                    } else {
                        htmlKel = '<tr><td colspan="5" class="text-center text-muted">Belum ada data keluarga.</td></tr>';
                    }
                    $('#table-keluarga-list tbody').html(htmlKel);

                    let htmlJabfung = '';
                    if (res.jabfung && res.jabfung.length > 0) {
                        let sorted = [...res.jabfung].sort((a, b) => {
                            let aktifA = (a.is_aktif == 1 || a.is_aktif === true) ? 1 : 0;
                            let aktifB = (b.is_aktif == 1 || b.is_aktif === true) ? 1 : 0;
                            if (aktifA !== aktifB) return aktifB - aktifA;
                            let kreditA = a.jabatan_fungsional ? (parseInt(a.jabatan_fungsional.angka_kredit) || 0) : 0;
                            let kreditB = b.jabatan_fungsional ? (parseInt(b.jabatan_fungsional.angka_kredit) || 0) : 0;
                            if (kreditA !== kreditB) return kreditB - kreditA;
                            return new Date(b.tanggal_sk || 0) - new Date(a.tanggal_sk || 0);
                        });
                    
                        sorted.forEach(j => {
                            let kodeJab = j.jabatan_fungsional ? (j.jabatan_fungsional.kode || '-') : '-';
                            let namaJab = j.jabatan_fungsional ? (j.jabatan_fungsional.nama_jabatan_fungsional || j.jabatan_fungsional.nama_jabatan || j.jabatan_fungsional.nama || '-') : '-';
                            let angkaKredit = j.jabatan_fungsional ? (j.jabatan_fungsional.angka_kredit || '-') : '-';
                            let statusBadge = (j.is_aktif == 1 || j.is_aktif === true)
                                ? '<span class="badge bg-success-subtle text-success">Aktif</span>' 
                                : '<span class="badge bg-secondary-subtle text-secondary">Tidak Aktif</span>';
                    
                            htmlJabfung += `
                            <tr>
                                <td><code>${kodeJab}</code></td>
                                <td>${namaJab}</td>
                                <td><span class="badge bg-light text-dark border">${angkaKredit}</span></td>
                                <td>${j.nomor_sk || '-'}</td>
                                <td>${j.tanggal_sk || '-'}</td>
                                <td class="text-center">${statusBadge}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-light-danger text-danger btn-delete-jabfung" data-id="${j.id}">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </td>
                            </tr>`;
                        });
                    } else {
                        htmlJabfung = '<tr><td colspan="7" class="text-center text-muted fst-italic">Belum ada riwayat jabatan fungsional tercatat.</td></tr>';
                    }
                    $('#table-jabfung-list tbody').html(htmlJabfung);

                    // Ringkasan & Riwayat Cuti & Izin
                    const sum = res.cuti_izin_summary;
                    if (sum) {
                        $('#rel-cuti-taken').text(`${sum.total_cuti_kali}x (${sum.total_cuti_hari} hr)`);
                        $('#rel-cuti-sisa').text(`${sum.sisa_kuota_cuti} / ${sum.kuota_tahunan} hr`);
                        $('#rel-cuti-tambahan').text(`${sum.cuti_tambahan_kali}x (${sum.cuti_tambahan_hari} hr)`);
                        $('#rel-izin-taken').text(`${sum.total_izin_kali}x (${sum.izin_disetujui_kali} ACC)`);
                    } else {
                        $('#rel-cuti-taken').text('0x (0 hr)');
                        $('#rel-cuti-sisa').text('12 / 12 hr');
                        $('#rel-cuti-tambahan').text('0x (0 hr)');
                        $('#rel-izin-taken').text('0x');
                    }

                    const statusBadgeFn = (st) => {
                        if (st === 'Pending') return '<span class="badge bg-warning-subtle text-warning">Pending</span>';
                        if (st === 'Disetujui') return '<span class="badge bg-success-subtle text-success">Disetujui</span>';
                        return '<span class="badge bg-danger-subtle text-danger">Ditolak</span>';
                    };

                    let htmlCutiRel = '';
                    if (res.cutis && res.cutis.length > 0) {
                        res.cutis.forEach(c => {
                            htmlCutiRel += `
                            <tr>
                                <td><code>${c.cuti_id}</code></td>
                                <td>${c.jenis_cuti}</td>
                                <td>${c.tanggal_format}</td>
                                <td class="text-center">${c.jumlah_hari} Hari</td>
                                <td class="text-center">${statusBadgeFn(c.status)}</td>
                                <td>${c.approved_by || '-'}</td>
                            </tr>`;
                        });
                    } else {
                        htmlCutiRel = '<tr><td colspan="6" class="text-center text-muted fst-italic">Belum ada riwayat pengajuan cuti.</td></tr>';
                    }
                    $('#table-cuti-relasi-list tbody').html(htmlCutiRel);

                    let htmlIzinRel = '';
                    if (res.perizinans && res.perizinans.length > 0) {
                        res.perizinans.forEach(iz => {
                            htmlIzinRel += `
                            <tr>
                                <td><code>${iz.perizinan_id}</code></td>
                                <td>${iz.jenis_izin}</td>
                                <td>${iz.tanggal_format} <small class="text-muted">(${iz.jam_format})</small></td>
                                <td>${iz.alasan || '-'}</td>
                                <td class="text-center">${statusBadgeFn(iz.status)}</td>
                                <td>${iz.approved_by || '-'}</td>
                            </tr>`;
                        });
                    } else {
                        htmlIzinRel = '<tr><td colspan="6" class="text-center text-muted fst-italic">Belum ada riwayat pengajuan izin.</td></tr>';
                    }
                    $('#table-izin-relasi-list tbody').html(htmlIzinRel);
                },
                error: function() {
                    Swal.fire({
                        target: document.getElementById('modal-detail'),
                        title: 'Gagal',
                        text: 'Tidak dapat mengambil detail relasi karyawan.',
                        icon: 'error'
                    });
                }
            });
        }

        // 7. Tambah Pendidikan via SweetAlert
        $(document).on('click', '#btn-add-pendidikan', function() {
            let karyawanId = $('#detail_karyawan_id').val();
            Swal.fire({
                target: document.getElementById('modal-detail'),
                title: 'Tambah Pendidikan',
                html: `
                    <div class="text-start px-2">
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-2">Jenjang <span class="text-danger">*</span></label>
                            <select id="sw-jenjang" class="form-select">
                                <option value="">-- Pilih Jenjang --</option>
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                                <option value="D3">D3</option>
                                <option value="S1">S1</option>
                                <option value="S2">S2</option>
                                <option value="S3">S3</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-2">Nama Institusi / Kampus <span class="text-danger">*</span></label>
                            <input type="text" id="sw-institusi" class="form-control" placeholder="Contoh: Universitas Indonesia">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-2">Jurusan / Program Studi</label>
                            <input type="text" id="sw-jurusan" class="form-control" placeholder="Contoh: Teknik Informatika">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-2">Tahun Lulus</label>
                            <input type="number" id="sw-tahun" class="form-control" placeholder="Contoh: 2022">
                        </div>
                    </div>
                `,
                confirmButtonText: 'Simpan',
                showCancelButton: true,
                cancelButtonText: 'Batal',
                confirmButtonColor: '#5d87ff',
                cancelButtonColor: '#6c757d',
                focusConfirm: false,
                didOpen: () => {
                    document.getElementById('sw-jenjang').focus();
                },
                preConfirm: () => {
                    let jenjang = document.getElementById('sw-jenjang').value;
                    let institusi = document.getElementById('sw-institusi').value.trim();
                    if (!jenjang || !institusi) {
                        Swal.showValidationMessage('Jenjang dan Nama Institusi wajib diisi!');
                        return false;
                    }
                    return {
                        karyawan_id: karyawanId,
                        jenjang: jenjang,
                        nama_institusi: institusi,
                        jurusan: document.getElementById('sw-jurusan').value.trim(),
                        tahun_lulus: document.getElementById('sw-tahun').value.trim(),
                        _token: "{{ csrf_token() }}"
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("{{ route('portal.slip.pendidikan.store') }}", result.value)
                     .done(res => {
                         Swal.fire({
                             target: document.getElementById('modal-detail'),
                             title: 'Berhasil',
                             text: res.message,
                             icon: 'success',
                             timer: 1500,
                             showConfirmButton: false
                         });
                         loadDetailData(karyawanId);
                         table.ajax.reload(null, false);
                         loadStatistik();
                     })
                     .fail(() => Swal.fire({
                         target: document.getElementById('modal-detail'),
                         title: 'Gagal',
                         text: 'Periksa kembali inputan Anda.',
                         icon: 'error'
                     }));
                }
            });
        });

        // 8. Hapus Pendidikan 
        $(document).on('click', '.btn-delete-pendidikan', function() {
            let id = $(this).data('id');
            let karyawanId = $('#detail_karyawan_id').val();
            let urlDelete = "{{ route('portal.slip.pendidikan.destroy', ':id') }}".replace(':id', id);

            Swal.fire({
                target: document.getElementById('modal-detail'),
                title: 'Hapus Pendidikan?',
                text: "Data akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: urlDelete,
                        type: 'DELETE',
                        data: { _token: "{{ csrf_token() }}" },
                        success: function(res) {
                            Toast.fire({ icon: 'success', title: res.message || 'Riwayat pendidikan berhasil dihapus' });
                            loadDetailData(karyawanId);
                            table.ajax.reload(null, false);
                            loadStatistik();
                        },
                        error: function(xhr) {
                            let msg = 'Gagal menghapus data.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                target: document.getElementById('modal-detail'),
                                title: 'Gagal',
                                text: msg,
                                icon: 'error'
                            });
                        }
                    });
                }
            });
        });

        // 9. Tambah Data Keluarga via SweetAlert
        $(document).on('click', '#btn-add-keluarga', function() {
            let karyawanId = $('#detail_karyawan_id').val();
            Swal.fire({
                target: document.getElementById('modal-detail'),
                title: 'Tambah Data Keluarga',
                html: `
                    <div class="text-start px-2">
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-2">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="sw-nama-keluarga" class="form-control" placeholder="Nama anggota keluarga">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-2">Hubungan <span class="text-danger">*</span></label>
                            <select id="sw-hubungan" class="form-select">
                                <option value="">-- Pilih Hubungan --</option>
                                <option value="suami">Suami</option>
                                <option value="istri">Istri</option>
                                <option value="anak">Anak</option>
                                <option value="ayah">Ayah</option>
                                <option value="ibu">Ibu</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-2">Pekerjaan</label>
                            <input type="text" id="sw-pekerjaan" class="form-control" placeholder="Pekerjaan">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-2">Nomor Telepon</label>
                            <input type="text" id="sw-telepon" class="form-control" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                `,
                confirmButtonText: 'Simpan',
                showCancelButton: true,
                cancelButtonText: 'Batal',
                confirmButtonColor: '#5d87ff',
                cancelButtonColor: '#6c757d',
                focusConfirm: false,
                didOpen: () => {
                    document.getElementById('sw-nama-keluarga').focus();
                },
                preConfirm: () => {
                    let nama = document.getElementById('sw-nama-keluarga').value.trim();
                    let hubungan = document.getElementById('sw-hubungan').value;
                    if (!nama || !hubungan) {
                        Swal.showValidationMessage('Nama Lengkap dan Hubungan wajib diisi!');
                        return false;
                    }
                    return {
                        karyawan_id: karyawanId,
                        nama: nama,
                        hubungan: hubungan,
                        pekerjaan: document.getElementById('sw-pekerjaan').value.trim(),
                        telepon: document.getElementById('sw-telepon').value.trim(),
                        _token: "{{ csrf_token() }}"
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("{{ route('portal.slip.keluarga.store') }}", result.value)
                     .done(res => {
                         Swal.fire({
                             target: document.getElementById('modal-detail'),
                             title: 'Berhasil',
                             text: res.message,
                             icon: 'success',
                             timer: 1500,
                             showConfirmButton: false
                         });
                         loadDetailData(karyawanId);
                         table.ajax.reload(null, false);
                         loadStatistik();
                     })
                     .fail(() => Swal.fire({
                         target: document.getElementById('modal-detail'),
                         title: 'Gagal',
                         text: 'Periksa kembali inputan Anda.',
                         icon: 'error'
                     }));
                }
            });
        });

        // 10. Hapus Data Keluarga
        $(document).on('click', '.btn-delete-keluarga', function() {
            let id = $(this).data('id');
            let karyawanId = $('#detail_karyawan_id').val();
            let urlDelete = "{{ route('portal.slip.keluarga.destroy', ':id') }}".replace(':id', id);

            Swal.fire({
                target: document.getElementById('modal-detail'),
                title: 'Hapus Keluarga?',
                text: "Data akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: urlDelete,
                        type: 'DELETE',
                        success: function(res) {
                            Toast.fire({ icon: 'success', title: res.message || 'Data keluarga berhasil dihapus' });
                            loadDetailData(karyawanId);
                            table.ajax.reload(null, false);
                            loadStatistik();
                        },
                        error: function(xhr) {
                            let msg = 'Gagal menghapus data.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                target: document.getElementById('modal-detail'),
                                title: 'Gagal',
                                text: msg,
                                icon: 'error'
                            });
                        }
                    });
                }
            });
        });

        // 11. Tambah Jabatan Fungsional via SweetAlert
        $(document).on('click', '#btn-add-jabfung', function() {
            let karyawanId = $('#detail_karyawan_id').val();
            
            let optionsMaster = '<option value="">-- Pilih Jabatan Fungsional --</option>';
            @isset($listJabfung)
                @foreach($listJabfung as $jf)
                    @php
                        $namaJf = $jf->nama_jabatan ?? $jf->nama_jabatan_fungsional ?? $jf->nama ?? '';
                    @endphp
                    optionsMaster += `<option value="{{ $jf->id }}">{{ $jf->kode }} - {{ $namaJf }}</option>`;
                @endforeach
            @endisset

            Swal.fire({
                target: document.getElementById('modal-detail'),
                title: 'Tambah Jabatan Fungsional',
                html: `
                    <div class="text-start px-2">
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-2">Jabatan Fungsional <span class="text-danger">*</span></label>
                            <select id="sw-jf-id" class="form-select">
                                ${optionsMaster}
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-2">Nomor SK</label>
                            <input type="text" id="sw-nomor-sk" class="form-control" placeholder="Contoh: SK/123/III/2026">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-2">Tanggal SK</label>
                            <input type="date" id="sw-tanggal-sk" class="form-control">
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="sw-is-aktif" value="1" checked>
                            <label class="form-check-label fw-semibold fs-2" for="sw-is-aktif">Jadikan Jabatan Aktif Saat Ini</label>
                        </div>
                    </div>
                `,
                confirmButtonText: 'Simpan',
                showCancelButton: true,
                cancelButtonText: 'Batal',
                confirmButtonColor: '#5d87ff',
                cancelButtonColor: '#6c757d',
                focusConfirm: false,
                preConfirm: () => {
                    let jfId = document.getElementById('sw-jf-id').value;
                    if (!jfId) {
                        Swal.showValidationMessage('Silakan pilih Jabatan Fungsional terlebih dahulu!');
                        return false;
                    }
                    return {
                        karyawan_id: karyawanId,
                        jabatan_fungsional_id: jfId,
                        nomor_sk: document.getElementById('sw-nomor-sk').value.trim(),
                        tanggal_sk: document.getElementById('sw-tanggal-sk').value,
                        is_aktif: document.getElementById('sw-is-aktif').checked ? 1 : 0,
                        _token: "{{ csrf_token() }}"
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("{{ route('portal.slip.jabatan_fungsional.store') ?? '#' }}", result.value)
                     .done(res => {
                         Swal.fire({
                             target: document.getElementById('modal-detail'),
                             title: 'Berhasil',
                             text: res.message || 'Jabatan Fungsional berhasil ditambahkan',
                             icon: 'success',
                             timer: 1500,
                             showConfirmButton: false
                         });
                         loadDetailData(karyawanId);
                         table.ajax.reload(null, false);
                         loadStatistik();
                     })
                     .fail(() => Swal.fire({
                         target: document.getElementById('modal-detail'),
                         title: 'Gagal',
                         text: 'Terjadi kesalahan saat menyimpan data.',
                         icon: 'error'
                     }));
                }
            });
        });
    
        // 12. Hapus Jabatan Fungsional 
        $(document).on('click', '.btn-delete-jabfung', function() {
            let id = $(this).data('id');
            let karyawanId = $('#detail_karyawan_id').val();
            let urlDelete = "{{ route('portal.slip.jabatan_fungsional.destroy', ':id') }}".replace(':id', id);

            Swal.fire({
                target: document.getElementById('modal-detail'),
                title: 'Hapus Riwayat Jabatan?',
                text: "Data akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: urlDelete,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            Toast.fire({ icon: 'success', title: res.message || 'Riwayat jabatan berhasil dihapus' });
                            loadDetailData(karyawanId);
                            table.ajax.reload(null, false);
                            loadStatistik();
                        },
                        error: function(xhr) {
                            let msg = 'Gagal menghapus data.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                target: document.getElementById('modal-detail'),
                                title: 'Gagal',
                                text: msg,
                                icon: 'error'
                            });
                        }
                    });
                }
            });
        });

        $('#btn-export-excel').off('click').on('click', function() {
            const today = new Date().toISOString().slice(0, 10);
            const defaultStart = $('#filter_start_date').val() || today.slice(0, 8) + '01';
            const defaultEnd = $('#filter_end_date').val() || today;

            Swal.fire({
                title: 'Export Rekap Kehadiran, Izin & Cuti',
                html: `
                    <div class="text-start">
                        <p class="text-muted small mb-3">Pilih rentang tanggal untuk rekap kehadiran, jumlah izin, dan jumlah cuti (mengikuti filter aktif saat ini).</p>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Dari Tanggal</label>
                            <input type="date" id="export_start_date" class="form-control" value="${defaultStart}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Sampai Tanggal</label>
                            <input type="date" id="export_end_date" class="form-control" value="${defaultEnd}">
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: '<i class="ti ti-file-spreadsheet me-1"></i> Download Excel',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#198754',
                preConfirm: () => {
                    const startDate = document.getElementById('export_start_date').value;
                    const endDate = document.getElementById('export_end_date').value;
                    if (!startDate || !endDate) {
                        Swal.showValidationMessage('Tanggal mulai dan tanggal selesai wajib diisi!');
                        return false;
                    }
                    if (startDate > endDate) {
                        Swal.showValidationMessage('Tanggal mulai tidak boleh lebih besar dari tanggal selesai!');
                        return false;
                    }
                    return { startDate, endDate };
                }
            }).then((result) => {
                if (!result.isConfirmed) return;

                const params = new URLSearchParams({
                    start_date: result.value.startDate,
                    end_date: result.value.endDate,
                    type: $('#filter_type').val() || '',
                    gender: $('#filter_gender').val() || '',
                    status_nikah: $('#filter_status_nikah').val() || '',
                    status_pegawai: $('#filter_status_pegawai').val() || '',
                    homebase: $('#filter_homebase').val() || '',
                    pendidikan: $('#filter_pendidikan').val() || '',
                    jabfung: $('#filter_jabfung').val() || '',
                    jumlah_anak: $('#filter_jumlah_anak').val() || ''
                });

                window.location.href = "{{ route('kepegawaian.karyawan.export') }}?" + params.toString();
            });
        });

        $('#btn-reload-table').on('click', function() {
            table.ajax.reload(null, false);
            loadStatistik();
        });
    });
</script>
@endpush