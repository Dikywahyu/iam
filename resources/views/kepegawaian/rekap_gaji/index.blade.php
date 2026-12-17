@extends('layouts.app')

@section('title', 'Rekap & Slip Gaji')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" />
<style>
    .hover-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.1) !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Rekapitulasi & Slip Gaji</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">Kepegawaian</li>
                            <li class="breadcrumb-item active" aria-current="page">Rekap Gaji</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>
    
    <!-- WIDGET RINGKASAN ANGGARAN GAJI -->
    <div class="row" id="widget-statistik">
        <!-- Card 1: Total Pegawai -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden hover-card" style="background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%); transition: all 0.3s ease;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase fs-2 fw-bold text-primary tracking-wide">Pegawai</span>
                        <div class="p-2 bg-primary-subtle rounded-circle text-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="ti ti-users fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1 text-primary" id="stat-pegawai">0</h3>
                    <span class="text-muted fs-2">Total Pegawai Diverifikasi</span>
                </div>
            </div>
        </div>
    
        <!-- Card 2: Total Bruto -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden hover-card" style="background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%); transition: all 0.3s ease;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase fs-2 fw-bold text-success tracking-wide">Bruto</span>
                        <div class="p-2 bg-success-subtle rounded-circle text-success d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="ti ti-wallet fs-5"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-1 text-success" id="stat-tunjangan">Rp 0</h4>
                    <span class="text-muted fs-2">Total Pendapatan Kotor</span>
                </div>
            </div>
        </div>
    
        <!-- Card 3: Total Potongan -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden hover-card" style="background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%); transition: all 0.3s ease;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase fs-2 fw-bold text-danger tracking-wide">Potongan</span>
                        <div class="p-2 bg-danger-subtle rounded-circle text-danger d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="ti ti-receipt-tax fs-5"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-1 text-danger" id="stat-potongan">Rp 0</h4>
                    <span class="text-muted fs-2">Total Seluruh Potongan</span>
                </div>
            </div>
        </div>
    
        <!-- Card 4: Gaji Bersih (THP) -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden hover-card" style="background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%); transition: all 0.3s ease;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase fs-2 fw-bold text-warning-emphasis tracking-wide">Take Home Pay</span>
                        <div class="p-2 bg-warning-subtle rounded-circle text-warning-emphasis d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="ti ti-cash-banknote fs-5"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-1 text-dark" id="stat-bersih">Rp 0</h4>
                    <span class="text-muted fs-2">Total Gaji Bersih Dibayar</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER SECTION -->
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="fw-semibold mb-3">Filter Rekapitulasi Gaji</h5>
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter Periode Gaji</label>
                    <select class="form-select" id="filter_periode_id">
                        <option value="">-- Semua Periode --</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Filter Karyawan</label>
                    <select class="form-select select2-filter" id="filter_karyawan_id" style="width: 100%;">
                        <option value="">-- Semua Karyawan --</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="button" id="btn-filter" class="btn btn-primary w-100">
                        <i class="ti ti-search fs-4 me-1"></i> Terapkan
                    </button>
                    <button type="button" id="btn-reset" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="ti ti-refresh fs-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h4 class="card-title mb-0">Daftar Rekap Gaji Karyawan</h4>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if(!empty($canEditKomponen))
                    <button id="btn-acc-bulk" class="btn btn-warning text-dark fw-semibold d-flex align-items-center gap-2" disabled>
                        <i class="ti ti-checks fs-4"></i> <span>ACC Massal (<span id="acc-selected-count">0</span>)</span>
                    </button>
                    <button id="btn-acc-periode" class="btn btn-success d-flex align-items-center gap-2">
                        <i class="ti ti-check-all fs-4"></i> <span>ACC Periode</span>
                    </button>
                    <button id="btn-reset-periode" class="btn btn-outline-danger d-flex align-items-center gap-2">
                        <i class="ti ti-trash-x fs-4"></i> <span>Reset Periode</span>
                    </button>
                    @endif
                    <button id="btn-wa-bulk" class="btn btn-primary d-flex align-items-center gap-2" disabled>
                        <i class="ti ti-brand-whatsapp fs-4"></i> <span>Kirim WA Terpilih (<span id="wa-selected-count">0</span>)</span>
                    </button>
                    <button id="btn-wa-manual" class="btn btn-outline-primary d-flex align-items-center gap-2">
                        <i class="ti ti-send fs-4"></i> <span>WA Manual</span>
                    </button>
                    <button id="btn-export-excel" class="btn btn-outline-success d-flex align-items-center gap-2">
                        <i class="ti ti-file-spreadsheet fs-4"></i> <span>Export Excel</span>
                    </button>
                    <button id="btn-generate" class="btn btn-success d-flex align-items-center gap-2">
                        <i class="ti ti-calculator fs-4"></i> <span>Generate Rekap Gaji</span>
                    </button>
                    <button id="btn-reload" class="btn btn-primary btn-light-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="rekap_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th width="3%" class="text-center">
                                <input type="checkbox" class="form-check-input" id="check-all-rekap" title="Pilih semua baris tampil">
                            </th>
                            <th>No</th>
                            <th>Periode</th>
                            <th>Karyawan &amp; No. WA</th>
                            <th>Total Tunjangan</th>
                            <th>Total Potongan</th>
                            <th>Gaji Bersih (THP)</th>
                            <th>Status</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Generate Rekap -->
<div class="modal fade" id="modal-generate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-generate">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Generate Rekap Gaji Periode</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Periode Gaji</label>
                        <select class="form-select periode-dropdown" name="periode_gaji_id" required>
                            <option value="">Pilih Periode...</option>
                        </select>
                        <small class="text-muted">Sistem akan melakukan kalkulasi otomatis berdasarkan input variabel karyawan pada periode tersebut.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" id="btn-submit-generate">Proses Kalkulasi</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Kirim WA Bulk (Baris Terpilih) -->
<div class="modal fade" id="modal-wa-bulk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-wa-bulk">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary-subtle">
                    <h5 class="modal-title fw-bold text-primary">
                        <i class="ti ti-brand-whatsapp me-1"></i> Kirim Notifikasi WA Bulk (<span id="modal-bulk-count">0</span> Pegawai)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div id="wa-bulk-summary" class="alert alert-info py-2 px-3 small mb-3"></div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Template Pesan WhatsApp</label>
                        <textarea name="message_template" id="wa-bulk-template" rows="6" class="form-control" required>Yth. {nama},

Informasi Slip Gaji Anda untuk periode *{periode}* telah tersedia:
- Total Tunjangan: {total_tunjangan}
- Total Potongan: {total_potongan}
- *Gaji Bersih (THP): {gaji_bersih}*
- Status: {status}

Lihat / cetak slip gaji Anda di:
{link_slip}

Terima kasih.</textarea>
                        <div class="mt-2 d-flex flex-wrap gap-1 align-items-center">
                            <small class="text-muted me-1">Placeholder:</small>
                            @foreach(['{nama}', '{periode}', '{gaji_pokok}', '{total_tunjangan}', '{total_potongan}', '{gaji_bersih}', '{status}', '{link_slip}', '{link_portal}'] as $ph)
                                <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-0 btn-wa-placeholder" data-ph="{{ $ph }}">{{ $ph }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">
                            WA API Key
                            <small class="text-muted fw-normal">
                                ({{ config('services.whatsapp.api_key') ? 'Opsional — sudah terkonfigurasi di .env' : 'Wajib diisi karena WA_API_KEY di .env masih kosong' }})
                            </small>
                        </label>
                        <input type="text" name="api_key" class="form-control" placeholder="Kosongkan jika memakai WA_API_KEY dari .env" {{ config('services.whatsapp.api_key') ? '' : 'required' }}>
                        <small class="text-muted">Endpoint: <code>{{ config('services.whatsapp.url') }}/api/v1/messages/bulk</code></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold" id="btn-submit-wa-bulk">
                        <i class="ti ti-send me-1"></i> Kirim ke Antrean WA
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Kirim WA Manual -->
<div class="modal fade" id="modal-wa-manual" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-wa-manual">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success-subtle">
                    <h5 class="modal-title fw-bold text-success">
                        <i class="ti ti-brand-whatsapp me-1"></i> Kirim Notifikasi WA Manual
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor WhatsApp Tujuan</label>
                        <input type="text" name="to" id="wa-manual-to" class="form-control" placeholder="Contoh: 081234567890 atau 6281234567890" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Isi Pesan</label>
                        <textarea name="message" id="wa-manual-message" rows="6" class="form-control" placeholder="Tulis pesan notifikasi gaji..." required></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">
                            WA API Key
                            <small class="text-muted fw-normal">
                                ({{ config('services.whatsapp.api_key') ? 'Opsional — sudah terkonfigurasi di .env' : 'Wajib diisi karena WA_API_KEY di .env masih kosong' }})
                            </small>
                        </label>
                        <input type="text" name="api_key" class="form-control" placeholder="Kosongkan jika memakai WA_API_KEY dari .env" {{ config('services.whatsapp.api_key') ? '' : 'required' }}>
                        <small class="text-muted">Endpoint: <code>{{ config('services.whatsapp.url') }}/api/v1/messages/send</code></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-semibold" id="btn-submit-wa-manual">
                        <i class="ti ti-send me-1"></i> Kirim Pesan Sekarang
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(!empty($canEditKomponen))
<!-- Modal Edit Komponen Gaji Terhubung -->
<div class="modal fade" id="modal-edit-komponen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="form-edit-komponen">
            @csrf
            <input type="hidden" id="komponen_rekap_id">
            <div class="modal-content">
                <div class="modal-header bg-warning-subtle">
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Edit Komponen Gaji Karyawan</h5>
                        <small class="text-muted" id="komponen-modal-subtitle">-</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">Ubah nilai variabel komponen di bawah ini; total tunjangan, potongan, &amp; THP akan otomatis dihitung ulang.</span>
                        <button type="button" id="btn-add-komponen-row" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="ti ti-plus me-1"></i> Tambah Komponen
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 55%;">Komponen Gaji</th>
                                    <th style="width: 35%;">Nilai Variabel / Nominal</th>
                                    <th style="width: 10%;" class="text-center">Hapus</th>
                                </tr>
                            </thead>
                            <tbody id="edit-komponen-tbody"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-semibold" id="btn-submit-edit-komponen">
                        <i class="ti ti-device-floppy me-1"></i> Simpan &amp; Hitung Ulang
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Modal Reset / Hapus Periode Tertentu -->
<div class="modal fade" id="modal-reset-periode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="form-reset-periode">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger-subtle">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="ti ti-alert-triangle me-1"></i> Reset / Hapus Rekap Periode
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Periode Gaji yang Akan Dihapus</label>
                        <select class="form-select periode-dropdown" name="periode_gaji_id" id="reset_periode_gaji_id" required>
                            <option value="">Pilih Periode...</option>
                        </select>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="delete_inputs" value="1" id="chk-delete-inputs">
                        <label class="form-check-label small" for="chk-delete-inputs">
                            Ikut hapus data <strong>Input Komponen Gaji</strong> pada periode ini (centang jika ingin menginput ulang dari nol)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-semibold" id="btn-submit-reset-periode">
                        Hapus Data Periode
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal ACC Massal Berdasarkan Periode -->
<div class="modal fade" id="modal-acc-periode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="form-acc-periode">
            <div class="modal-content">
                <div class="modal-header bg-success-subtle">
                    <h5 class="modal-title text-success fw-bold">
                        <i class="ti ti-check-all me-1"></i> ACC Massal Berdasarkan Periode
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        Semua data <strong>Rekapitulasi &amp; Slip Gaji</strong> yang belum berstatus Paid (ACC) pada periode terpilih akan diubah menjadi <strong>Paid (ACC)</strong> dan langsung terlihat di Portal Gaji karyawan.
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Periode Gaji <span class="text-danger">*</span></label>
                        <select class="form-select periode-dropdown" id="acc_periode_gaji_id" name="periode_gaji_id" required>
                            <option value="">-- Pilih Periode --</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-semibold" id="btn-submit-acc-periode">
                        ACC Semua Data Periode
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Library SheetJS (XLSX) untuk Export Excel murni (.xlsx) -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2-filter').select2({ theme: 'bootstrap-5', placeholder: "-- Semua Karyawan --", allowClear: true });

        const CAN_EDIT_KOMPONEN = @json($canEditKomponen ?? false);
        var selectedRekapIds = new Set();

        // Inisialisasi DataTables dengan parameter filter
        var table = $('#rekap_table').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: "{{ route('kepegawaian.rekap_gaji.data') }}",
                data: function(d) {
                    d.periode_gaji_id = $('#filter_periode_id').val();
                    d.karyawan_id = $('#filter_karyawan_id').val();
                },
                dataSrc: 'data'
            },
            columns: [
                {
                    data: 'id',
                    orderable: false,
                    className: 'text-center',
                    render: function(id) {
                        let checked = selectedRekapIds.has(String(id)) ? 'checked' : '';
                        return `<input type="checkbox" class="form-check-input rekap-row-check" value="${id}" ${checked}>`;
                    }
                },
                { data: null, render: (data, type, row, meta) => meta.row + 1, className: 'text-center' },
                { data: 'periode_gaji.nama', render: val => val || '-' },
                { 
                    data: null, 
                    render: function(data) {
                        let nama = data.karyawan ? `${data.karyawan.first_name} ${data.karyawan.last_name || ''}`.trim() : '-';
                        let waBadge = data.phone
                            ? `<small class="text-success d-block"><i class="ti ti-brand-whatsapp"></i> ${data.phone}</small>`
                            : `<small class="text-danger d-block">No. WA belum diisi</small>`;
                        return `<h6 class="fw-semibold mb-0">${nama}</h6>${waBadge}`;
                    }
                },
                { data: 'total_tunjangan', render: val => 'Rp ' + parseFloat(val || 0).toLocaleString('id-ID') },
                { data: 'total_potongan', render: val => 'Rp ' + parseFloat(val || 0).toLocaleString('id-ID') },
                { data: 'gaji_bersih', render: val => '<strong class="text-primary">Rp ' + parseFloat(val || 0).toLocaleString('id-ID') + '</strong>' },
                { 
                    data: 'status_pembayaran', 
                    render: val => val === 'paid' ? '<span class="badge bg-success-subtle text-success">Paid</span>' : '<span class="badge bg-warning-subtle text-warning">Pending</span>' 
                },
                {
                    data: null,
                    orderable: false,
                    render: function(data) {
                        return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/kepegawaian/rekap-gaji/${data.hash_id}/slip" target="_blank"><i class="ti ti-file-text fs-4 me-2"></i> Cetak Slip Gaji</a></li>
                                ${CAN_EDIT_KOMPONEN ? `<li><button type="button" class="dropdown-item text-warning btn-edit-komponen" data-id="${data.id}"><i class="ti ti-edit fs-4 me-2"></i> Edit Komponen Gaji</button></li>` : ''}
                                <li><button type="button" class="dropdown-item text-success btn-row-wa-manual" data-id="${data.id}"><i class="ti ti-brand-whatsapp fs-4 me-2"></i> Kirim WA Manual</button></li>
                                <li><button class="dropdown-item text-danger btn-delete" data-id="${data.id}"><i class="ti ti-trash fs-4 me-2"></i> Hapus Rekap</button></li>
                            </ul>
                        </div>`;
                    }
                }
            ]
        });

        function refreshBulkWaButton() {
            $('#wa-selected-count').text(selectedRekapIds.size);
            $('#btn-wa-bulk').prop('disabled', selectedRekapIds.size === 0);
            $('#acc-selected-count').text(selectedRekapIds.size);
            $('#btn-acc-bulk').prop('disabled', selectedRekapIds.size === 0);
        }

        $(document).on('change', '.rekap-row-check', function() {
            let id = String($(this).val());
            if ($(this).is(':checked')) {
                selectedRekapIds.add(id);
            } else {
                selectedRekapIds.delete(id);
            }
            refreshBulkWaButton();
        });

        $('#check-all-rekap').on('change', function() {
            let isChecked = $(this).is(':checked');
            table.rows({ search: 'applied' }).nodes().to$().find('.rekap-row-check').each(function() {
                $(this).prop('checked', isChecked);
                let id = String($(this).val());
                if (isChecked) selectedRekapIds.add(id);
                else selectedRekapIds.delete(id);
            });
            refreshBulkWaButton();
        });

        $('.btn-wa-placeholder').click(function() {
            let ph = $(this).data('ph');
            let ta = $('#wa-bulk-template');
            ta.val(ta.val() + ' ' + ph);
            ta.focus();
        });

        $('#btn-reset-periode').click(function() {
            $('#form-reset-periode')[0].reset();
            let currentFilterPeriode = $('#filter_periode_id').val();
            if (currentFilterPeriode) {
                $('#reset_periode_gaji_id').val(currentFilterPeriode);
            }
            $('#modal-reset-periode').modal('show');
        });

        $('#form-reset-periode').submit(function(e) {
            e.preventDefault();
            let periodeName = $('#reset_periode_gaji_id option:selected').text().trim();
            Swal.fire({
                title: `Hapus Semua Rekap Periode "${periodeName}"?`,
                text: 'Data rekap gaji pada periode tersebut akan dihapus permanen agar dapat diinput/generate ulang.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus Periode Ini',
                cancelButtonText: 'Batal'
            }).then(res => {
                if (!res.isConfirmed) return;
                let btn = $('#btn-submit-reset-periode');
                btn.prop('disabled', true).text('Menghapus...');

                $.post("{{ route('kepegawaian.rekap_gaji.destroy_periode') }}", $(this).serialize())
                    .done(resp => {
                        $('#modal-reset-periode').modal('hide');
                        selectedRekapIds.clear();
                        $('#check-all-rekap').prop('checked', false);
                        refreshBulkWaButton();
                        table.ajax.reload(null, false);
                        loadStatistik();
                        Swal.fire('Berhasil!', resp.message, 'success');
                    })
                    .fail(xhr => {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal mereset periode.', 'error');
                    })
                    .always(() => {
                        btn.prop('disabled', false).text('Hapus Data Periode');
                    });
            });
        });

        $('#btn-acc-periode').click(function() {
            const activePeriode = $('#filter_periode_id').val();
            if (activePeriode) {
                $('#acc_periode_gaji_id').val(activePeriode);
            } else {
                $('#acc_periode_gaji_id').val('');
            }
            $('#modal-acc-periode').modal('show');
        });

        $('#form-acc-periode').submit(function(e) {
            e.preventDefault();
            const periodeId = $('#acc_periode_gaji_id').val();
            const periodeText = $('#acc_periode_gaji_id option:selected').text();
            if (!periodeId) {
                Swal.fire('Peringatan', 'Silakan pilih periode gaji terlebih dahulu.', 'warning');
                return;
            }

            Swal.fire({
                title: `ACC Semua Slip Periode "${periodeText}"?`,
                text: 'Seluruh slip gaji pada periode ini yang masih Pending/Draft akan disetujui (Paid) dan langsung terlihat oleh karyawan.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, ACC Sekarang',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#198754'
            }).then((result) => {
                if (!result.isConfirmed) return;

                const btn = $('#btn-submit-acc-periode');
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Memproses...');

                $.post("{{ route('kepegawaian.rekap_gaji.acc_periode') }}", {
                        _token: "{{ csrf_token() }}",
                        periode_gaji_id: periodeId
                    })
                    .done(resp => {
                        $('#modal-acc-periode').modal('hide');
                        table.ajax.reload(null, false);
                        loadStatistik();
                        Swal.fire('Berhasil!', resp.message, 'success');
                    })
                    .fail(xhr => {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal melakukan ACC periode.', 'error');
                    })
                    .always(() => {
                        btn.prop('disabled', false).text('ACC Semua Data Periode');
                    });
            });
        });

        $('#btn-acc-bulk').click(function() {
            if (selectedRekapIds.size === 0) return;
            Swal.fire({
                title: `ACC Massal ${selectedRekapIds.size} Slip Gaji?`,
                text: 'Status slip yang dipilih akan diubah menjadi Paid (ACC) dan langsung terlihat di Portal Gaji karyawan.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, ACC Sekarang',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (!result.isConfirmed) return;
                let btn = $('#btn-acc-bulk');
                btn.prop('disabled', true);
                $.post("{{ route('kepegawaian.rekap_gaji.acc_bulk') }}", {
                    _token: "{{ csrf_token() }}",
                    rekap_ids: Array.from(selectedRekapIds)
                }).done(res => {
                    selectedRekapIds.clear();
                    $('#check-all-rekap').prop('checked', false);
                    refreshBulkWaButton();
                    table.ajax.reload(null, false);
                    loadStatistik();
                    Swal.fire('Berhasil!', res.message, 'success');
                }).fail(xhr => {
                    Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal melakukan ACC massal.', 'error');
                    refreshBulkWaButton();
                });
            });
        });

        $('#btn-wa-bulk').click(function() {
            let allRows = table.rows().data().toArray();
            let selectedRows = allRows.filter(r => selectedRekapIds.has(String(r.id)));
            let withPhone = selectedRows.filter(r => !!r.phone).length;
            let withoutPhone = selectedRows.length - withPhone;

            $('#modal-bulk-count').text(selectedRows.length);
            $('#wa-bulk-summary').html(
                `Dipilih <strong>${selectedRows.length}</strong> pegawai &bull; ` +
                `<span class="text-success fw-semibold">${withPhone} memiliki No. WA</span> &bull; ` +
                `<span class="${withoutPhone > 0 ? 'text-danger fw-semibold' : 'text-muted'}">${withoutPhone} tanpa No. WA (akan dilewati)</span>`
            );
            $('#modal-wa-bulk').modal('show');
        });

        $('#form-wa-bulk').submit(function(e) {
            e.preventDefault();
            let btn = $('#btn-submit-wa-bulk');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Mengirim...');

            $.ajax({
                url: "{{ route('kepegawaian.rekap_gaji.send_wa_bulk') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    rekap_ids: Array.from(selectedRekapIds),
                    message_template: $('#wa-bulk-template').val(),
                    api_key: $(this).find('input[name="api_key"]').val()
                },
                success: function(res) {
                    $('#modal-wa-bulk').modal('hide');
                    Swal.fire('Berhasil!', res.message, 'success');
                },
                error: function(xhr) {
                    Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal mengirim WA Bulk.', 'error');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="ti ti-send me-1"></i> Kirim ke Antrean WA');
                }
            });
        });

        $('#btn-wa-manual').click(function() {
            $('#wa-manual-to').val('');
            $('#wa-manual-message').val('');
            $('#modal-wa-manual').modal('show');
        });

        $(document).on('click', '.btn-row-wa-manual', function() {
            let rowId = String($(this).data('id'));
            let rowData = table.rows().data().toArray().find(r => String(r.id) === rowId);
            if (!rowData) return;

            let nama = rowData.karyawan ? `${rowData.karyawan.first_name} ${rowData.karyawan.last_name || ''}`.trim() : 'Bapak/Ibu Pegawai';
            let periode = rowData.periode_gaji ? rowData.periode_gaji.nama : '-';
            let thp = 'Rp ' + parseFloat(rowData.gaji_bersih || 0).toLocaleString('id-ID');
            let slipUrl = `${window.location.origin}/kepegawaian/rekap-gaji/${rowData.hash_id}/slip`;

            $('#wa-manual-to').val(rowData.phone || '');
            $('#wa-manual-message').val(
                `Yth. ${nama},\n\nInformasi Slip Gaji Anda untuk periode *${periode}* telah tersedia.\n` +
                `Gaji Bersih (THP): *${thp}*\n\n` +
                `Lihat slip gaji: ${slipUrl}\n\nTerima kasih.`
            );
            $('#modal-wa-manual').modal('show');
        });

        $('#form-wa-manual').submit(function(e) {
            e.preventDefault();
            let btn = $('#btn-submit-wa-manual');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Mengirim...');

            $.ajax({
                url: "{{ route('kepegawaian.rekap_gaji.send_wa_manual') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $('#modal-wa-manual').modal('hide');
                    Swal.fire('Berhasil!', res.message, 'success');
                },
                error: function(xhr) {
                    Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal mengirim WA manual.', 'error');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="ti ti-send me-1"></i> Kirim Pesan Sekarang');
                }
            });
        });

        // FITUR EXPORT EXCEL (.xlsx) OTOMATIS SESUAI FILTER & PENCARIAN TABEL
        $('#btn-export-excel').click(function() {
            // Mengambil seluruh baris yang sedang tampil/terfilter di DataTables (termasuk semua halaman pagination)
            let filteredRows = table.rows({ search: 'applied' }).data().toArray();

            if (filteredRows.length === 0) {
                Swal.fire('Data Kosong', 'Tidak ada data rekap gaji untuk di-export.', 'warning');
                return;
            }

            // Susun data dalam format array of objects agar header kolom rapi & angka bertipe numerik
            let excelData = filteredRows.map((item, idx) => {
                let namaKaryawan = item.karyawan 
                    ? `${item.karyawan.first_name} ${item.karyawan.last_name || ''}`.trim() 
                    : '-';
                let nipy = item.karyawan ? (item.karyawan.id_user || '-') : '-';
                let jabatan = item.karyawan ? (item.karyawan.jabatan || '-') : '-';

                return {
                    'No': idx + 1,
                    'Periode Gaji': item.periode_gaji ? item.periode_gaji.nama : '-',
                    'NIPY / ID User': nipy,
                    'Nama Karyawan': namaKaryawan,
                    'Jabatan': jabatan,
                    'Total Tunjangan (Bruto)': parseFloat(item.total_tunjangan || 0),
                    'Total Potongan': parseFloat(item.total_potongan || 0),
                    'Gaji Bersih (THP)': parseFloat(item.gaji_bersih || 0),
                    'Status Pembayaran': (item.status_pembayaran || 'pending').toUpperCase()
                };
            });

            // Buat Worksheet & Workbook Excel
            let ws = XLSX.utils.json_to_sheet(excelData);

            // Atur lebar kolom otomatis agar tidak terpotong saat dibuka di Excel
            ws['!cols'] = [
                { wch: 5 },  // No
                { wch: 25 }, // Periode
                { wch: 22 }, // NIPY
                { wch: 35 }, // Nama Karyawan
                { wch: 25 }, // Jabatan
                { wch: 22 }, // Total Tunjangan
                { wch: 20 }, // Total Potongan
                { wch: 22 }, // Gaji Bersih
                { wch: 18 }  // Status
            ];

            let wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Rekap Gaji");

            // Nama file dinamis sesuai periode yang dipilih
            let periodeText = $('#filter_periode_id').val() 
                ? $('#filter_periode_id option:selected').text().trim().replace(/[^a-zA-Z0-9]/g, '_') 
                : 'Semua_Periode';
            let fileName = `Rekap_Gaji_${periodeText}_${new Date().toISOString().slice(0,10)}.xlsx`;

            XLSX.writeFile(wb, fileName);
        });

        // Load opsi untuk select filter & modal
        function loadDropdowns() {
            $.get("{{ route('kepegawaian.periode_gaji.data') }}", function(res) {
                let optModal = '<option value="">Pilih Periode...</option>';
                let optFilter = '<option value="">-- Semua Periode --</option>';
                (res.data || []).forEach(p => {
                    optModal += `<option value="${p.id}">${p.nama}</option>`;
                    optFilter += `<option value="${p.id}">${p.nama}</option>`;
                });
                $('.periode-dropdown').html(optModal);
                $('#filter_periode_id').html(optFilter);
            });

            $.get("{{ route('kepegawaian.karyawan.data') }}", function(res) {
                let optFilter = '<option value="">-- Semua Karyawan --</option>';
                (res.data || []).forEach(kry => {
                    let namaLengkap = `${kry.first_name} ${kry.last_name || ''}`;
                    optFilter += `<option value="${kry.id}">${namaLengkap}</option>`;
                });
                $('#filter_karyawan_id').html(optFilter).trigger('change');
            });
        }

        loadDropdowns();

        // Fungsi untuk memuat data statistik widget
        function loadStatistik() {
            $.ajax({
                url: "{{ route('kepegawaian.rekap_gaji.statistik') }}",
                type: "GET",
                data: {
                    periode_gaji_id: $('#filter_periode_id').val(),
                    karyawan_id: $('#filter_karyawan_id').val()
                },
                success: function(res) {
                    if(res.status === 'success') {
                        let d = res.data;
                        $('#stat-pegawai').text(d.total_pegawai.toLocaleString('id-ID'));
                        $('#stat-tunjangan').text('Rp ' + Math.round(d.total_tunjangan).toLocaleString('id-ID'));
                        $('#stat-potongan').text('Rp ' + Math.round(d.total_potongan).toLocaleString('id-ID'));
                        $('#stat-bersih').text('Rp ' + Math.round(d.total_gaji_bersih).toLocaleString('id-ID'));
                    }
                }
            });
        }
    
        loadStatistik();
    
        $('#btn-filter').click(function() {
            table.ajax.reload();
            loadStatistik();
        });
    
        $('#btn-reset').click(function() {
            $('#filter_periode_id').val('');
            $('#filter_karyawan_id').val(null).trigger('change');
            table.ajax.reload();
            loadStatistik();
        });

        $('#btn-generate').click(function() {
            $('#modal-generate').modal('show');
        });

        $('#form-generate').submit(function(e) {
            e.preventDefault();
            let btn = $('#btn-submit-generate');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menghitung...');

            $.ajax({
                url: "{{ route('kepegawaian.rekap_gaji.generate') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $('#modal-generate').modal('hide');
                    btn.prop('disabled', false).html('Proses Kalkulasi');
                    Swal.fire({ title: 'Berhasil!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                    table.ajax.reload(null, false);
                    loadStatistik();
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('Proses Kalkulasi');
                    Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan.', 'error');
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Hapus Rekap?',
                text: "Data rekap dan rincian slip gaji ini akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/kepegawaian/rekap-gaji/${id}`,
                        type: "DELETE",
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            Swal.fire({ title: 'Terhapus!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                            table.ajax.reload(null, false);
                            loadStatistik();
                        }
                    });
                }
            });
        });

        $('#btn-reload').click(() => {
            table.ajax.reload(null, false);
            loadStatistik();
        });

        // Edit Komponen Gaji Terhubung (Khusus Super Admin, BAUK, Kepegawaian)
        let masterKomponenList = [];

        function buildKomponenRowHtml(selectedId = '', nilai = 0) {
            let options = '<option value="">-- Pilih Komponen --</option>';
            masterKomponenList.forEach(k => {
                let sel = String(k.id) === String(selectedId) ? 'selected' : '';
                options += `<option value="${k.id}" ${sel}>${k.nama} (${k.type} / ${k.calculation_type})</option>`;
            });

            return `
                <tr class="edit-komponen-row">
                    <td>
                        <select class="form-select form-select-sm komponen-select" required>${options}</select>
                    </td>
                    <td>
                        <input type="number" step="any" class="form-control form-control-sm komponen-nilai" value="${nilai}" required>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-light-danger text-danger btn-remove-komponen-row"><i class="ti ti-x"></i></button>
                    </td>
                </tr>`;
        }

        $(document).on('click', '.btn-edit-komponen', function() {
            let rekapId = $(this).data('id');
            $('#komponen_rekap_id').val(rekapId);
            $('#edit-komponen-tbody').html('<tr><td colspan="3" class="text-center py-3 text-muted">Memuat komponen...</td></tr>');
            $('#modal-edit-komponen').modal('show');

            $.get(`/kepegawaian/rekap-gaji/${rekapId}/komponen`, function(res) {
                let d = res.data || {};
                masterKomponenList = d.all_komponen || [];
                $('#komponen-modal-subtitle').text(`${d.karyawan || '-'} • ${d.periode || '-'}`);

                let tbody = $('#edit-komponen-tbody');
                tbody.empty();
                let items = d.items || [];
                if (items.length === 0) {
                    tbody.append(buildKomponenRowHtml('', 0));
                } else {
                    items.forEach(it => tbody.append(buildKomponenRowHtml(it.komponen_gaji_id, it.nilai_variabel)));
                }
            }).fail(xhr => {
                $('#modal-edit-komponen').modal('hide');
                Swal.fire('Gagal', xhr.responseJSON?.message || 'Tidak dapat memuat komponen.', 'error');
            });
        });

        $('#btn-add-komponen-row').on('click', function() {
            $('#edit-komponen-tbody').append(buildKomponenRowHtml('', 0));
        });

        $(document).on('click', '.btn-remove-komponen-row', function() {
            $(this).closest('tr').remove();
        });

        $('#form-edit-komponen').on('submit', function(e) {
            e.preventDefault();
            let rekapId = $('#komponen_rekap_id').val();
            let btn = $('#btn-submit-edit-komponen');
            let items = [];

            $('#edit-komponen-tbody .edit-komponen-row').each(function() {
                let kid = $(this).find('.komponen-select').val();
                let val = $(this).find('.komponen-nilai').val();
                if (kid) {
                    items.push({ komponen_gaji_id: kid, nilai_variabel: val || 0 });
                }
            });

            btn.prop('disabled', true).text('Menyimpan...');

            $.ajax({
                url: `/kepegawaian/rekap-gaji/${rekapId}/komponen`,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    items: items
                },
                success: function(res) {
                    $('#modal-edit-komponen').modal('hide');
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, timer: 1800, showConfirmButton: false });
                    table.ajax.reload(null, false);
                    loadStatistik();
                },
                error: function(xhr) {
                    Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal memperbarui komponen gaji.', 'error');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="ti ti-device-floppy me-1"></i> Simpan &amp; Hitung Ulang');
                }
            });
        });
    });
</script>
@endpush