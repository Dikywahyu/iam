@extends('layouts.app')

@section('title', 'Manajemen Cuti')

@push('styles')
<style>
    .custom-nav-pills .nav-link {
        color: #5A6A85;
        background-color: transparent;
        border: 1px solid transparent;
        transition: all 0.3s ease-in-out;
    }
    .custom-nav-pills .nav-link:hover {
        background-color: rgba(93, 135, 255, 0.08);
        color: #5D87FF;
    }
    .custom-nav-pills .nav-link.active {
        background-color: #5D87FF !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(93, 135, 255, 0.3);
    }
    .custom-nav-pills .nav-link.active i {
        color: #fff !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <h4 class="fw-semibold mb-8">Manajemen Cuti Pegawai</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item" aria-current="page">Kepegawaian</li>
                    <li class="breadcrumb-item active" aria-current="page">Cuti</li>
                </ol>
            </nav>
        </div>
    </div>

    @php
        $openApprovalTab = $isAdmin && request('tab') === 'approval';
    @endphp

    <!-- NAV TABS UNTUK MEMISAHKAN TABEL -->
    <div class="card border-0 shadow-sm mb-4 bg-white">
        <div class="card-body py-2 px-3">
            <ul class="nav nav-pills custom-nav-pills justify-content-start gap-2 my-2" id="pills-tab" role="tablist">
                <!-- TAB 1: CUTI SAYA -->
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ !$openApprovalTab ? 'active' : '' }} d-flex align-items-center gap-2 px-4 py-2 fw-semibold rounded-pill transition-all" 
                            id="pills-mandiri-tab" 
                            data-bs-toggle="pill" 
                            data-bs-target="#pills-mandiri" 
                            type="button" role="tab" aria-controls="pills-mandiri" aria-selected="{{ !$openApprovalTab ? 'true' : 'false' }}">
                        <i class="ti ti-user fs-5 text-primary"></i> 
                        <span>Cuti Saya</span>
                    </button>
                </li>
    
                <!-- TAB 2: PERSETUJUAN / APPROVAL -->
                @if($isAdmin)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $openApprovalTab ? 'active' : '' }} d-flex align-items-center gap-2 px-4 py-2 fw-semibold rounded-pill transition-all text-dark" 
                            id="pills-approval-tab" 
                            data-bs-toggle="pill" 
                            data-bs-target="#pills-approval" 
                            type="button" role="tab" aria-controls="pills-approval" aria-selected="{{ $openApprovalTab ? 'true' : 'false' }}">
                        <i class="ti ti-users fs-5 text-primary"></i> 
                        <span>Persetujuan Unit</span>
                        <span class="badge bg-danger rounded-pill ms-1 d-none" id="pending-approval-count">0</span>
                    </button>
                </li>
                @endif
            </ul>
        </div>
    </div>

    <div class="tab-content" id="pills-tabContent">
        <!-- TAB 1: CUTI MILIK SENDIRI -->
        <div class="tab-pane fade {{ !$openApprovalTab ? 'show active' : '' }}" id="pills-mandiri" role="tabpanel" aria-labelledby="pills-mandiri-tab" tabindex="0">
            @if(!empty($personalSummary))
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm h-100 bg-primary-subtle mb-0">
                        <div class="card-body p-3">
                            <span class="fs-2 text-primary fw-semibold d-block">Kuota Cuti Tahunan</span>
                            <h4 class="fw-bold text-primary mb-0" id="sum-sisa-kuota">{{ $personalSummary['sisa_kuota_cuti'] }} / {{ $personalSummary['kuota_tahunan'] }} Hari</h4>
                            <small class="text-muted fs-1">Terpakai tahun ini: <span id="sum-terpakai-tahun">{{ $personalSummary['cuti_tahunan_hari'] }}</span> hari</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm h-100 bg-warning-subtle mb-0">
                        <div class="card-body p-3">
                            <span class="fs-2 text-warning fw-semibold d-block">Batas Bulanan (Tahunan)</span>
                            <h4 class="fw-bold text-warning mb-0"><span id="sum-bulan-ini">{{ $personalSummary['cuti_tahunan_bulan_ini'] }}</span> / {{ $personalSummary['batas_bulanan'] }} Hari</h4>
                            <small class="text-muted fs-1">Sisa bulan ini: <span id="sum-sisa-bulan">{{ $personalSummary['sisa_kuota_bulan_ini'] }}</span> hari</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm h-100 bg-success-subtle mb-0">
                        <div class="card-body p-3">
                            <span class="fs-2 text-success fw-semibold d-block">Cuti Tambahan (Non-Kuota)</span>
                            <h4 class="fw-bold text-success mb-0"><span id="sum-tambahan-kali">{{ $personalSummary['cuti_tambahan_kali'] }}</span>x (<span id="sum-tambahan-hari">{{ $personalSummary['cuti_tambahan_hari'] }}</span> hr)</h4>
                            <small class="text-muted fs-1">Hamil, menikah, ibadah, dll.</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm h-100 bg-info-subtle mb-0">
                        <div class="card-body p-3">
                            <span class="fs-2 text-info fw-semibold d-block">Riwayat Izin Tahun Ini</span>
                            <h4 class="fw-bold text-info mb-0">{{ $personalSummary['total_izin_kali'] }}x Izin</h4>
                            <small class="text-muted fs-1">{{ $personalSummary['izin_disetujui_kali'] }} disetujui, {{ $personalSummary['izin_pending_kali'] }} pending</small>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if(empty($canRequestCuti))
            <div class="alert alert-danger border-danger mb-3" role="alert">
                <i class="ti ti-lock me-1"></i>
                <strong>Akses Pengajuan Cuti Dibatasi:</strong> Role akun Anda tidak termasuk dalam daftar role yang diperbolehkan mengajukan cuti pegawai.
            </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <h5 class="card-title fw-semibold mb-0">Daftar Pengajuan Cuti Saya</h5>
                        @if(!empty($canRequestCuti))
                        <button class="btn btn-primary d-flex align-items-center gap-2" id="btn-tambah-cuti">
                            <i class="ti ti-plus fs-4"></i> Ajukan Cuti
                        </button>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table id="table-cuti-mandiri" class="table table-striped table-bordered align-middle w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>ID Cuti</th>
                                    <th>Jenis Cuti</th>
                                    <th>Tanggal Cuti</th>
                                    <th>Jumlah Hari</th>
                                    <th>Status</th>
                                    <th class="text-center" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: PERSETUJUAN / APPROVAL (KHUSUS PENANGGUNG JAWAB UNIT / KEPEGAWAIAN) -->
        @if($isAdmin)
        <div class="tab-pane fade {{ $openApprovalTab ? 'show active' : '' }}" id="pills-approval" role="tabpanel" aria-labelledby="pills-approval-tab" tabindex="0">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">Persetujuan Cuti Unit Kerja</h5>
                        <p class="text-muted fs-2 mb-2">Kelola dan tinjau pengajuan cuti yang masuk sesuai kewenangan Anda.</p>

                        <div class="alert alert-light-info border border-info-subtle text-dark mb-0 py-2 px-3 fs-2">
                            @if(!empty($isKepegawaian))
                                <i class="ti ti-shield-check text-info me-1"></i>
                                <strong>Mode Role Kepegawaian:</strong> Anda dapat melihat dan memberikan ACC/Tolak untuk pengajuan cuti dari <strong>seluruh unit kerja</strong> (termasuk saat Penanggung Jawab unit berhalangan).
                            @else
                                <i class="ti ti-info-circle text-info me-1"></i>
                                <strong>Mode Penanggung Jawab Unit:</strong> Anda hanya melihat pengajuan cuti anggota unit kerja yang Anda ampu. Jika Anda berhalangan memberikan konfirmasi, silakan hubungi bagian <strong>Kepegawaian</strong> untuk proses ACC
                                @if(!empty($kepegawaianContacts) && $kepegawaianContacts->isNotEmpty())
                                    ({{ $kepegawaianContacts->map(fn($k) => $k->name . ($k->phone ? ' - ' . $k->phone : ''))->implode(', ') }}).
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="table-cuti-approval" class="table table-striped table-bordered align-middle w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>ID Cuti</th>
                                    <th>Nama Pegawai</th>
                                    <th>Unit Kerja</th>
                                    <th>Jenis Cuti</th>
                                    <th>Tanggal Cuti</th>
                                    <th>Jumlah Hari</th>
                                    <th>Status</th>
                                    <th>Diproses Oleh</th>
                                    <th class="text-center" width="16%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- MODAL FORM PENGAJUAN / EDIT CUTI -->
<div class="modal fade" id="modal-cuti" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-cuti">
            @csrf
            <input type="hidden" id="cuti_id" name="id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="modal-cuti-title">Form Pengajuan Cuti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Cuti</label>
                        <select class="form-select" name="jenis_cuti" id="jenis_cuti" required>
                            <option value="">-- Pilih Jenis Cuti --</option>
                            @foreach(($cutiTypes ?? []) as $typeKey => $typeMeta)
                                <option value="{{ $typeKey }}"
                                    data-desc="{{ $typeMeta['description'] ?? '' }}"
                                    data-annual="{{ !empty($typeMeta['counts_toward_annual_quota']) ? '1' : '0' }}"
                                    data-max="{{ $typeMeta['max_days_per_request'] ?? '' }}">
                                    {{ $typeMeta['label'] ?? $typeKey }}{{ empty($typeMeta['counts_toward_annual_quota']) ? ' (Di Luar Kuota Tahunan)' : ' (Kuota Tahunan)' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-1" id="jenis-cuti-hint">Pilih jenis cuti untuk melihat ketentuan batas harinya.</small>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Tanggal Mulai</label>
                            <input type="date" class="form-control" name="tanggal_mulai" id="tanggal_mulai" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Tanggal Selesai</label>
                            <input type="date" class="form-control" name="tanggal_selesai" id="tanggal_selesai" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Jumlah Hari</label>
                            <input type="number" class="form-control" name="jumlah_hari" id="jumlah_hari" min="1" required placeholder="Otomatis / Manual">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alasan Cuti</label>
                        <textarea class="form-control" name="alasan" id="alasan" rows="3" required placeholder="Tuliskan alasan pengajuan cuti..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-save-cuti" class="btn btn-primary">Kirim Pengajuan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL DETAIL / REVIEW CUTI (UNTUK PENANGGUNG JAWAB) -->
<div class="modal fade" id="modal-detail-cuti" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Detail Pengajuan Cuti</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start">
                <table class="table table-borderless">
                    <tr>
                        <td class="fw-semibold text-muted" width="35%">Nama Pegawai</td>
                        <td id="det-nama"></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Unit Kerja</td>
                        <td id="det-unit"></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">ID Cuti</td>
                        <td id="det-id"></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Jenis Cuti</td>
                        <td id="det-jenis"></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Tanggal Mulai</td>
                        <td id="det-mulai"></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Tanggal Selesai</td>
                        <td id="det-selesai"></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Jumlah Hari</td>
                        <td id="det-hari"></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Alasan</td>
                        <td id="det-alasan"></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Status</td>
                        <td id="det-status"></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Diproses Oleh</td>
                        <td id="det-approved-by"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer" id="det-footer-actions">
                <!-- Tombol ACC / Tolak dinamis muncul di sini jika status Pending -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function refreshQuotaWidgets(summary) {
            if (!summary) return;
            $('#sum-sisa-kuota').text(`${summary.sisa_kuota_cuti} / ${summary.kuota_tahunan} Hari`);
            $('#sum-terpakai-tahun').text(summary.cuti_tahunan_hari);
            $('#sum-bulan-ini').text(summary.cuti_tahunan_bulan_ini);
            $('#sum-sisa-bulan').text(summary.sisa_kuota_bulan_ini);
            $('#sum-tambahan-kali').text(summary.cuti_tambahan_kali);
            $('#sum-tambahan-hari').text(summary.cuti_tambahan_hari);
        }

        // 1. Inisialisasi DataTable: Tabel Cuti Saya (Mandiri)
        var tableMandiri = $('#table-cuti-mandiri').DataTable({
            responsive: true,
            processing: true,
            serverSide: false,
            ajax: {
                url: "{{ route('kepegawaian.cuti.data') }}",
                type: "GET",
                data: { view_type: 'mine' },
                dataSrc: function(res) {
                    if (res.summary) refreshQuotaWidgets(res.summary);
                    return res.data || [];
                }
            },
            columns: [
                { data: 'cuti_id', render: val => `<span class="fw-bold">${val}</span>` },
                { data: 'jenis_cuti' },
                { data: 'tanggal_format' },
                { data: 'jumlah_hari', render: val => `${val} Hari` },
                { 
                    data: 'status',
                    render: function(val) {
                        if(val === 'Pending') return '<span class="badge bg-warning-subtle text-warning">Pending</span>';
                        if(val === 'Disetujui') return '<span class="badge bg-success-subtle text-success">Disetujui</span>';
                        return '<span class="badge bg-danger-subtle text-danger">Ditolak</span>';
                    }
                },
                { 
                    data: null,
                    orderable: false,
                    className: 'text-center',
                    render: function(data) {
                        if(data.status === 'Pending') {
                            return `
                                <button class="btn btn-sm btn-warning text-white btn-edit" data-id="${data.id}" data-jenis="${data.jenis_cuti}" data-mulai="${data.tanggal_mulai}" data-selesai="${data.tanggal_selesai}" data-hari="${data.jumlah_hari}" data-alasan="${data.alasan}" title="Edit"><i class="ti ti-edit"></i></button>
                                <button class="btn btn-sm btn-danger btn-delete" data-id="${data.id}" title="Batalkan"><i class="ti ti-x"></i></button>
                            `;
                        }
                        return `<span class="text-muted fs-2">Selesai</span>`;
                    }
                }
            ],
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", emptyTable: "Belum ada riwayat pengajuan cuti." }
        });

        // 2. Inisialisasi DataTable: Tabel Persetujuan Bawahan (Approval)
        @if($isAdmin)
        var approvalCache = {};
        var tableApproval = $('#table-cuti-approval').DataTable({
            responsive: true,
            processing: true,
            serverSide: false,
            ajax: {
                url: "{{ route('kepegawaian.cuti.data') }}",
                type: "GET",
                data: { view_type: 'approval' },
                dataSrc: function(res) {
                    const rows = res.data || [];
                    approvalCache = {};
                    let pendingTotal = 0;
                    rows.forEach(item => {
                        approvalCache[item.id] = item;
                        if (item.status === 'Pending') pendingTotal++;
                    });
                    if (pendingTotal > 0) {
                        $('#pending-approval-count').text(pendingTotal).removeClass('d-none');
                    } else {
                        $('#pending-approval-count').addClass('d-none');
                    }
                    return rows;
                }
            },
            columns: [
                { data: 'cuti_id', render: val => `<span class="fw-bold">${val}</span>` },
                { data: 'nama_karyawan' },
                { data: 'nama_unit', render: val => `<span class="badge bg-light text-dark border">${val || '-'}</span>` },
                { data: 'jenis_cuti' },
                { data: 'tanggal_format' },
                { data: 'jumlah_hari', render: val => `${val} Hari` },
                { 
                    data: 'status',
                    render: function(val) {
                        if(val === 'Pending') return '<span class="badge bg-warning-subtle text-warning">Pending</span>';
                        if(val === 'Disetujui') return '<span class="badge bg-success-subtle text-success">Disetujui</span>';
                        return '<span class="badge bg-danger-subtle text-danger">Ditolak</span>';
                    }
                },
                { data: 'approved_by', render: val => val ? `<span class="text-muted fs-2">${val}</span>` : '<span class="text-muted">-</span>' },
                { 
                    data: null,
                    orderable: false,
                    className: 'text-center',
                    render: function(data) {
                        return `<button class="btn btn-sm btn-info text-white btn-detail" data-id="${data.id}">
                            <i class="ti ti-eye"></i> Detail & Review
                        </button>`;
                    }
                }
            ],
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", emptyTable: "Tidak ada pengajuan cuti masuk." }
        });

        $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function () {
            if (tableApproval) tableApproval.columns.adjust();
            if (tableMandiri) tableMandiri.columns.adjust();
        });
        @endif

        // Kalkulasi Otomatis Tanggal / Hari
        function hitungHari() {
            let start = $('#tanggal_mulai').val();
            let end = $('#tanggal_selesai').val();
            if (start && end) {
                let d1 = new Date(start);
                let d2 = new Date(end);
                let diffTime = d2 - d1;
                let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                if (diffDays > 0) {
                    $('#jumlah_hari').val(diffDays);
                } else {
                    $('#jumlah_hari').val('');
                }
            }
        }

        $('#tanggal_mulai, #tanggal_selesai').change(function() {
            let start = $('#tanggal_mulai').val();
            let end = $('#tanggal_selesai').val();
            if(start && end && end >= start) {
                hitungHari();
            }
        });

        function updateJenisCutiHint() {
            const opt = $('#jenis_cuti option:selected');
            const desc = opt.data('desc');
            $('#jenis-cuti-hint').text(desc || 'Pilih jenis cuti untuk melihat ketentuan batas harinya.');
        }
        $('#jenis_cuti').on('change', updateJenisCutiHint);

        // Buka Modal Tambah Cuti
        $('#btn-tambah-cuti').click(function() {
            $('#form-cuti')[0].reset();
            $('#cuti_id').val('');
            $('#modal-cuti-title').text('Form Pengajuan Cuti');
            updateJenisCutiHint();
            $('#modal-cuti').modal('show');
        });

        // Buka Modal Edit Cuti
        $(document).on('click', '.btn-edit', function() {
            let btn = $(this);
            $('#cuti_id').val(btn.data('id'));
            $('#jenis_cuti').val(btn.data('jenis'));
            $('#tanggal_mulai').val(btn.data('mulai'));
            $('#tanggal_selesai').val(btn.data('selesai'));
            $('#jumlah_hari').val(btn.data('hari'));
            $('#alasan').val(btn.data('alasan'));
            $('#modal-cuti-title').text('Edit Pengajuan Cuti');
            updateJenisCutiHint();
            $('#modal-cuti').modal('show');
        });

        // Submit Form Cuti (Tambah/Edit)
        $('#form-cuti').submit(function(e) {
            e.preventDefault();
            let id = $('#cuti_id').val();
            let url = id ? `/kepegawaian/cuti/update/${id}` : `{{ route('kepegawaian.cuti.store') }}`;
            let formData = $(this).serialize();
            if (id) { formData += '&_method=PUT'; }
        
            $.ajax({
                url: url, 
                type: 'POST',
                data: formData,
                success: function(res) {
                    $('#modal-cuti').modal('hide');
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
                    tableMandiri.ajax.reload(null, false);
                    if (typeof tableApproval !== 'undefined') tableApproval.ajax.reload(null, false);
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON?.message || 'Periksa kembali inputan anda.';
                    if (xhr.responseJSON?.errors) {
                        msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    }
                    Swal.fire({ title: 'Gagal', html: msg, icon: 'error' });
                }
            });
        });

        // Batalkan Cuti
        $(document).on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Batalkan Cuti?', text: "Pengajuan cuti ini akan dihapus.", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Batalkan!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/kepegawaian/cuti/delete/${id}`, type: "DELETE", data: { "_token": "{{ csrf_token() }}" },
                        success: function(res) {
                            Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 2000, showConfirmButton: false });
                            tableMandiri.ajax.reload(null, false);
                            if (typeof tableApproval !== 'undefined') tableApproval.ajax.reload(null, false);
                        }
                    });
                }
            });
        });

        // Klik Tombol Detail & Review Pengajuan Bawahan
        $(document).on('click', '.btn-detail', function() {
            let id = $(this).data('id');
            let item = (typeof approvalCache !== 'undefined' && approvalCache[id]) ? approvalCache[id] : null;
            if (!item) return;

            let status = item.status;

            $('#det-nama').text(item.nama_karyawan || '-');
            $('#det-unit').text(item.nama_unit || '-');
            $('#det-id').text(item.cuti_id || '-');
            $('#det-jenis').text(item.jenis_cuti || '-');
            $('#det-mulai').text(item.tanggal_mulai || '-');
            $('#det-selesai').text(item.tanggal_selesai || '-');
            $('#det-hari').text((item.jumlah_hari || 0) + ' Hari');
            $('#det-alasan').text(item.alasan || '-');
            $('#det-approved-by').text(item.approved_by || '-');
            
            let badgeStatus = '';
            if(status === 'Pending') badgeStatus = '<span class="badge bg-warning-subtle text-warning">Pending</span>';
            else if(status === 'Disetujui') badgeStatus = '<span class="badge bg-success-subtle text-success">Disetujui</span>';
            else badgeStatus = '<span class="badge bg-danger-subtle text-danger">Ditolak</span>';
            $('#det-status').html(badgeStatus);

            let footerHtml = '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>';
            if(status === 'Pending') {
                footerHtml += `
                    <button type="button" class="btn btn-danger btn-acc-modal" data-id="${id}" data-status="Ditolak"><i class="ti ti-ban"></i> Tolak</button>
                    <button type="button" class="btn btn-success btn-acc-modal" data-id="${id}" data-status="Disetujui"><i class="ti ti-check"></i> ACC</button>
                `;
            }
            $('#det-footer-actions').html(footerHtml);
            $('#modal-detail-cuti').modal('show');
        });

        // Eksekusi ACC / Tolak dari Modal Detail
        $(document).on('click', '.btn-acc-modal', function() {
            let id = $(this).data('id');
            let status = $(this).data('status');
            
            Swal.fire({
                title: `Ubah Status menjadi ${status}?`, icon: 'question',
                showCancelButton: true, confirmButtonText: 'Ya, Lanjutkan'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/kepegawaian/cuti/status/${id}`, type: 'POST',
                        data: { _token: "{{ csrf_token() }}" , status: status },
                        success: function(res) {
                            $('#modal-detail-cuti').modal('hide');
                            Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
                            if (typeof tableApproval !== 'undefined') tableApproval.ajax.reload(null, false);
                            tableMandiri.ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Tidak dapat memproses status pengajuan.', 'error');
                        }
                    });
                }
            });
        });

    });
</script>
@endpush