@extends('layouts.app')

@section('title', 'Manajemen Perizinan')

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

    /* Animasi denyut untuk penanda Pending */
    @keyframes pulse-badge {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 174, 31, 0.7); }
        70% { transform: scale(1.08); box-shadow: 0 0 0 6px rgba(255, 174, 31, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 174, 31, 0); }
    }
    .badge-pulse {
        animation: pulse-badge 1.8s infinite;
    }

    /* Highlight lembut pada baris tabel yang masih Pending */
    tr.row-pending {
        background-color: rgba(255, 174, 31, 0.08) !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <h4 class="fw-semibold mb-8">Manajemen Perizinan Pegawai</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item" aria-current="page">Kepegawaian</li>
                    <li class="breadcrumb-item active" aria-current="page">Perizinan</li>
                </ol>
            </nav>
        </div>
    </div>

    @php
        $openApprovalTab = $isAdmin && request('tab') === 'approval';
    @endphp

    <!-- NAV TABS -->
    <div class="card border-0 shadow-sm mb-4 bg-white">
        <div class="card-body py-2 px-3">
            <ul class="nav nav-pills custom-nav-pills justify-content-start gap-2 my-2" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ !$openApprovalTab ? 'active' : '' }} d-flex align-items-center gap-2 px-4 py-2 fw-semibold rounded-pill transition-all" 
                            id="pills-mandiri-tab" data-bs-toggle="pill" data-bs-target="#pills-mandiri" type="button" role="tab">
                        <i class="ti ti-user fs-5 text-primary"></i> 
                        <span>Izin Saya</span>
                        <!-- Badge Counter Izin Mandiri Pending -->
                        <span id="badge-pending-mandiri" class="badge rounded-pill bg-warning text-dark d-none">0</span>
                    </button>
                </li>
    
                @if($isAdmin)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $openApprovalTab ? 'active' : '' }} d-flex align-items-center gap-2 px-4 py-2 fw-semibold rounded-pill transition-all text-dark" 
                            id="pills-approval-tab" data-bs-toggle="pill" data-bs-target="#pills-approval" type="button" role="tab">
                        <i class="ti ti-users fs-5 text-primary"></i> 
                        <span>Persetujuan Unit</span>
                        <!-- Badge Counter Approval Pending -->
                        <span id="badge-pending-approval" class="badge rounded-pill bg-danger text-white badge-pulse d-none">0</span>
                    </button>
                </li>
                @endif
            </ul>
        </div>
    </div>

    <div class="tab-content" id="pills-tabContent">
        <!-- TAB 1: MANDIRI -->
        <div class="tab-pane fade {{ !$openApprovalTab ? 'show active' : '' }}" id="pills-mandiri" role="tabpanel" tabindex="0">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <h5 class="card-title fw-semibold mb-0">Daftar Pengajuan Izin Saya</h5>
                        <button class="btn btn-primary d-flex align-items-center gap-2" id="btn-tambah-izin">
                            <i class="ti ti-plus fs-4"></i> Ajukan Izin
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table id="table-izin-mandiri" class="table table-striped table-bordered align-middle w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>ID Izin</th>
                                    <th>Jenis Izin</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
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

        <!-- TAB 2: APPROVAL -->
        @if($isAdmin)
        <div class="tab-pane fade {{ $openApprovalTab ? 'show active' : '' }}" id="pills-approval" role="tabpanel" tabindex="0">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">Persetujuan Izin Unit Kerja</h5>
                        <p class="text-muted fs-2 mb-2">Kelola dan tinjau pengajuan izin yang masuk sesuai kewenangan Anda.</p>

                        <div class="alert alert-light-info border border-info-subtle text-dark mb-0 py-2 px-3 fs-2">
                            @if(!empty($isKepegawaian))
                                <i class="ti ti-shield-check text-info me-1"></i>
                                <strong>Mode Role Kepegawaian:</strong> Anda dapat melihat dan memberikan ACC/Tolak untuk pengajuan izin dari <strong>seluruh unit kerja</strong> (termasuk saat Penanggung Jawab unit berhalangan).
                            @else
                                <i class="ti ti-info-circle text-info me-1"></i>
                                <strong>Mode Penanggung Jawab Unit:</strong> Anda hanya melihat pengajuan izin anggota unit kerja yang Anda ampu. Jika Anda berhalangan memberikan konfirmasi, silakan hubungi bagian <strong>Kepegawaian</strong> untuk proses ACC
                                @if(!empty($kepegawaianContacts) && $kepegawaianContacts->isNotEmpty())
                                    ({{ $kepegawaianContacts->map(fn($k) => $k->name . ($k->phone ? ' - ' . $k->phone : ''))->implode(', ') }}).
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- Banner Alert Otomatis Jika Ada Pending -->
                    <div id="alert-pending-approval" class="alert alert-warning border-warning d-flex align-items-center gap-2 d-none" role="alert">
                        <i class="ti ti-alert-triangle fs-5 text-warning"></i>
                        <div>
                            Terdapat <strong id="text-pending-count">0</strong> pengajuan izin berstatus <strong>Pending</strong> yang menunggu persetujuan Anda.
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="table-izin-approval" class="table table-bordered align-middle w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>ID Izin</th>
                                    <th>Nama Pegawai</th>
                                    <th>Unit Kerja</th>
                                    <th>Jenis Izin</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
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

<!-- MODAL FORM PENGAJUAN / EDIT -->
<div class="modal fade" id="modal-izin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-izin" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="izin_id" name="id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="modal-izin-title">Form Pengajuan Izin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Izin</label>
                        <select class="form-select" name="jenis_izin" id="jenis_izin" required>
                            <option value="">-- Pilih Jenis Izin --</option>
                            <option value="Terlambat Masuk">Terlambat Masuk</option>
                            <option value="Pulang Cepat">Pulang Cepat</option>
                            <option value="Keluar Kantor Sementara">Keluar Kantor Sementara</option>
                            <option value="Tidak Masuk (Keperluan Lain)">Tidak Masuk (Keperluan Lain)</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Tanggal Izin</label>
                            <input type="date" class="form-control" name="tanggal_izin" id="tanggal_izin" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Jam Mulai</label>
                            <input type="time" class="form-control" name="jam_mulai" id="jam_mulai" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Jam Selesai</label>
                            <input type="time" class="form-control" name="jam_selesai" id="jam_selesai" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alasan Izin</label>
                        <textarea class="form-control" name="alasan" id="alasan" rows="3" required placeholder="Tuliskan alasan..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bukti Lampiran (Opsional)</label>
                        <input type="file" class="form-control" name="bukti_lampiran" id="bukti_lampiran">
                        <small class="text-muted">Format: JPG, PNG, PDF. Maks: 2MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-save-izin" class="btn btn-primary">Kirim Pengajuan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL DETAIL / REVIEW -->
<div class="modal fade" id="modal-detail-izin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom bg-light-subtle">
                <h5 class="modal-title fw-semibold">
                    <i class="ti ti-file-description text-primary me-2"></i>Detail Pengajuan Izin
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-sm-4 text-muted fw-medium">Nama Pegawai</div>
                    <div class="col-sm-8 fw-semibold text-dark" id="det-nama">-</div>

                    <div class="col-sm-4 text-muted fw-medium">Unit Kerja</div>
                    <div class="col-sm-8" id="det-unit">-</div>

                    <div class="col-sm-4 text-muted fw-medium">ID Izin</div>
                    <div class="col-sm-8"><span class="badge bg-secondary-subtle text-secondary font-monospace" id="det-id">-</span></div>

                    <div class="col-sm-4 text-muted fw-medium">Jenis Izin</div>
                    <div class="col-sm-8 fw-medium" id="det-jenis">-</div>

                    <div class="col-sm-4 text-muted fw-medium">Tanggal & Jam</div>
                    <div class="col-sm-8">
                        <span id="det-tanggal" class="fw-medium">-</span> 
                        <span class="text-muted mx-1">•</span> 
                        <span id="det-jam" class="text-muted">-</span>
                    </div>

                    <div class="col-sm-4 text-muted fw-medium">Status</div>
                    <div class="col-sm-8" id="det-status">-</div>

                    <div class="col-sm-4 text-muted fw-medium">Diproses Oleh</div>
                    <div class="col-sm-8" id="det-approved-by">-</div>

                    <div class="col-12"><hr class="my-1 text-muted opacity-25"></div>

                    <div class="col-sm-4 text-muted fw-medium">Alasan Izin</div>
                    <div class="col-sm-8">
                        <div class="p-3 bg-light rounded border-start border-3 border-primary text-dark" id="det-alasan" style="white-space: pre-line;">-</div>
                    </div>

                    <div class="col-sm-4 text-muted fw-medium">Bukti Lampiran</div>
                    <div class="col-sm-8" id="det-lampiran">-</div>
                </div>
            </div>

            <div class="modal-footer border-top bg-light-subtle gap-2" id="det-footer-actions">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // Helper escape HTML agar atribut data-* aman dari tanda kutip
        function escapeHtml(text) {
            if (!text) return '';
            return String(text)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Fungsi untuk memperbarui badge notifikasi Pending
        function updatePendingIndicator(rows, badgeSelector, alertSelector = null, textCountSelector = null) {
            let pendingCount = rows.filter(item => item.status === 'Pending').length;
            let $badge = $(badgeSelector);

            if (pendingCount > 0) {
                $badge.text(pendingCount).removeClass('d-none');
                if (alertSelector) $(alertSelector).removeClass('d-none');
                if (textCountSelector) $(textCountSelector).text(pendingCount);
            } else {
                $badge.addClass('d-none');
                if (alertSelector) $(alertSelector).addClass('d-none');
            }
        }

        var tableMandiri = $('#table-izin-mandiri').DataTable({
            responsive: true, processing: true, serverSide: false,
            ajax: { url: "{{ route('kepegawaian.perizinan.data') }}", type: "GET", data: { view_type: 'mine' } },
            drawCallback: function() {
                let data = this.api().rows().data().toArray();
                updatePendingIndicator(data, '#badge-pending-mandiri');
            },
            columns: [
                { data: 'perizinan_id', render: val => `<span class="fw-bold">${val}</span>` },
                { data: 'jenis_izin' },
                { data: 'tanggal_format' },
                { data: 'jam_format' },
                { 
                    data: 'status',
                    render: val => val === 'Pending' 
                        ? '<span class="badge bg-warning-subtle text-warning"><i class="ti ti-clock me-1"></i>Pending</span>' 
                        : (val === 'Disetujui' 
                            ? '<span class="badge bg-success-subtle text-success"><i class="ti ti-check me-1"></i>Disetujui</span>' 
                            : '<span class="badge bg-danger-subtle text-danger"><i class="ti ti-x me-1"></i>Ditolak</span>')
                },
                { 
                    data: null, orderable: false, className: 'text-center',
                    render: function(data) {
                        if(data.status === 'Pending') {
                            return `<button class="btn btn-sm btn-warning text-white btn-edit" data-id="${data.id}" data-jenis="${data.jenis_izin}" data-tanggal="${data.tanggal_izin}" data-mulai="${data.jam_mulai}" data-selesai="${data.jam_selesai}" data-alasan="${escapeHtml(data.alasan)}"><i class="ti ti-edit"></i></button>
                                    <button class="btn btn-sm btn-danger btn-delete" data-id="${data.id}"><i class="ti ti-x"></i></button>`;
                        }
                        return `<span class="text-muted fs-2">Selesai</span>`;
                    }
                }
            ],
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", emptyTable: "Belum ada riwayat pengajuan izin." }
        });

        @if($isAdmin)
        var tableApproval = $('#table-izin-approval').DataTable({
            responsive: true, processing: true, serverSide: false,
            ajax: { url: "{{ route('kepegawaian.perizinan.data') }}", type: "GET", data: { view_type: 'approval' } },
            // Beri warna highlight pada baris yang statusnya masih Pending
            createdRow: function(row, data) {
                if (data.status === 'Pending') {
                    $(row).addClass('row-pending');
                }
            },
            // Update angka badge di tab Persetujuan Unit & banner alert
            drawCallback: function() {
                let data = this.api().rows().data().toArray();
                updatePendingIndicator(data, '#badge-pending-approval', '#alert-pending-approval', '#text-pending-count');
            },
            columns: [
                { 
                    data: 'perizinan_id', 
                    render: (val, type, row) => row.status === 'Pending' 
                        ? `<span class="fw-bold text-dark">${val}</span> <span class="badge bg-warning text-dark ms-1" style="font-size: 10px;">BARU</span>`
                        : `<span class="fw-bold">${val}</span>`
                },
                { data: 'nama_karyawan', render: val => `<span class="fw-medium">${val}</span>` },
                { data: 'nama_unit', render: val => `<span class="badge bg-light text-dark border">${val || '-'}</span>` },
                { data: 'jenis_izin' },
                { data: 'tanggal_format' },
                { data: 'jam_format' },
                { 
                    data: 'status',
                    render: val => val === 'Pending' 
                        ? '<span class="badge bg-warning-subtle text-warning fw-semibold"><i class="ti ti-clock me-1"></i>Pending</span>' 
                        : (val === 'Disetujui' 
                            ? '<span class="badge bg-success-subtle text-success"><i class="ti ti-check me-1"></i>Disetujui</span>' 
                            : '<span class="badge bg-danger-subtle text-danger"><i class="ti ti-x me-1"></i>Ditolak</span>')
                },
                { data: 'approved_by', render: val => val ? `<span class="text-muted fs-2">${escapeHtml(val)}</span>` : '<span class="text-muted">-</span>' },
                { 
                    data: null, orderable: false, className: 'text-center',
                    render: function(data) {
                        // Arahkan ke route /lampiran-izin/{filename} agar berjalan tanpa storage:link
                        let fileName = data.bukti_lampiran ? data.bukti_lampiran.split('/').pop() : '';
                        let lampiranPath = fileName ? `/lampiran-izin/${fileName}` : '';

                        let btnClass = data.status === 'Pending' ? 'btn-warning text-dark fw-semibold' : 'btn-info text-white';
                        let btnLabel = data.status === 'Pending' ? '<i class="ti ti-eye"></i> Tinjau' : '<i class="ti ti-eye"></i> Detail';

                        return `<button class="btn btn-sm ${btnClass} btn-detail" 
                            data-id="${data.id}" 
                            data-izin_id="${data.perizinan_id}" 
                            data-nama="${escapeHtml(data.nama_karyawan)}" 
                            data-unit="${escapeHtml(data.nama_unit || '-')}"
                            data-jenis="${escapeHtml(data.jenis_izin)}" 
                            data-tanggal="${data.tanggal_format}" 
                            data-jam="${data.jam_format}" 
                            data-alasan="${escapeHtml(data.alasan)}" 
                            data-lampiran="${lampiranPath}" 
                            data-approved_by="${escapeHtml(data.approved_by || '-')}"
                            data-status="${data.status}">
                            ${btnLabel}
                        </button>`;
                    }
                }
            ],
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", emptyTable: "Tidak ada pengajuan izin masuk." }
        });
        @endif

        $('#btn-tambah-izin').click(function() {
            $('#form-izin')[0].reset();
            $('#izin_id').val('');
            $('#modal-izin-title').text('Form Pengajuan Izin');
            $('#modal-izin').modal('show');
        });

        $(document).on('click', '.btn-edit', function() {
            let btn = $(this);
            $('#izin_id').val(btn.data('id'));
            $('#jenis_izin').val(btn.data('jenis'));
            $('#tanggal_izin').val(btn.data('tanggal'));
            $('#jam_mulai').val(btn.data('mulai'));
            $('#jam_selesai').val(btn.data('selesai'));
            $('#alasan').val(btn.data('alasan'));
            $('#modal-izin-title').text('Edit Pengajuan Izin');
            $('#modal-izin').modal('show');
        });

        $('#form-izin').submit(function(e) {
            e.preventDefault();
            let id = $('#izin_id').val();
            let url = id ? `/kepegawaian/perizinan/update/${id}` : `{{ route('kepegawaian.perizinan.store') }}`;
            
            let formData = new FormData(this);
            if (id) { formData.append('_method', 'PUT'); }

            $.ajax({
                url: url, type: 'POST', data: formData,
                processData: false, contentType: false,
                success: function(res) {
                    $('#modal-izin').modal('hide');
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
                    tableMandiri.ajax.reload(null, false);
                    @if($isAdmin) tableApproval.ajax.reload(null, false); @endif
                },
                error: function(xhr) {
                    Swal.fire('Gagal', xhr.responseJSON.message || 'Periksa kembali inputan anda.', 'error');
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Batalkan Izin?', text: "Pengajuan izin ini akan dihapus.", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Batalkan!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/kepegawaian/perizinan/delete/${id}`, type: "DELETE", data: { "_token": "{{ csrf_token() }}" },
                        success: function(res) {
                            Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 2000, showConfirmButton: false });
                            tableMandiri.ajax.reload(null, false);
                            @if($isAdmin) tableApproval.ajax.reload(null, false); @endif
                        }
                    });
                }
            });
        });

        $(document).on('click', '.btn-detail', function() {
            let btn = $(this);
            let id = btn.data('id');
            let status = btn.data('status');
            let lampiranUrl = btn.data('lampiran');
        
            $('#det-nama').text(btn.data('nama'));
            $('#det-unit').text(btn.data('unit') || '-');
            $('#det-id').text(btn.data('izin_id'));
            $('#det-jenis').text(btn.data('jenis'));
            $('#det-tanggal').text(btn.data('tanggal'));
            $('#det-jam').text(btn.data('jam'));
            $('#det-alasan').text(btn.data('alasan'));
            $('#det-approved-by').text(btn.data('approved_by') || '-');
        
            if (lampiranUrl && lampiranUrl !== '-') {
                let isImage = /\.(jpg|jpeg|png|gif|webp)$/i.test(lampiranUrl);
                if (isImage) {
                    $('#det-lampiran').html(`
                        <div class="d-flex flex-column align-items-start gap-2">
                            <a href="${lampiranUrl}" target="_blank" class="d-inline-block border rounded p-1 bg-light shadow-sm" title="Klik untuk memperbesar">
                                <img src="${lampiranUrl}" alt="Bukti Lampiran" class="img-fluid rounded" style="max-height: 140px; object-fit: cover;">
                            </a>
                            <a href="${lampiranUrl}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="ti ti-external-link me-1"></i> Lihat Ukuran Penuh
                            </a>
                        </div>
                    `);
                } else {
                    $('#det-lampiran').html(`
                        <a href="${lampiranUrl}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="ti ti-file-text me-1"></i> Buka Dokumen Lampiran
                        </a>
                    `);
                }
            } else {
                $('#det-lampiran').html('<span class="text-muted fst-italic">Tidak ada lampiran</span>');
            }
        
            let badgeStatus = '';
            if (status === 'Pending') {
                badgeStatus = '<span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill"><i class="ti ti-clock me-1"></i> Pending</span>';
            } else if (status === 'Disetujui') {
                badgeStatus = '<span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill"><i class="ti ti-circle-check me-1"></i> Disetujui</span>';
            } else {
                badgeStatus = '<span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill"><i class="ti ti-circle-x me-1"></i> Ditolak</span>';
            }
            $('#det-status').html(badgeStatus);
        
            let footerHtml = `<button type="button" class="btn btn-light border" data-bs-dismiss="modal">Tutup</button>`;
            if (status === 'Pending') {
                footerHtml += `
                    <button type="button" class="btn btn-danger btn-acc-modal" data-id="${id}" data-status="Ditolak">
                        <i class="ti ti-ban me-1"></i> Tolak
                    </button>
                    <button type="button" class="btn btn-success btn-acc-modal" data-id="${id}" data-status="Disetujui">
                        <i class="ti ti-check me-1"></i> ACC
                    </button>`;
            }
            $('#det-footer-actions').html(footerHtml);
            
            $('#modal-detail-izin').modal('show');
        });

        $(document).on('click', '.btn-acc-modal', function() {
            let id = $(this).data('id');
            let status = $(this).data('status');
            
            Swal.fire({
                title: `Ubah Status menjadi ${status}?`, icon: 'question',
                showCancelButton: true, confirmButtonText: 'Ya, Lanjutkan'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/kepegawaian/perizinan/status/${id}`, type: 'POST',
                        data: { _token: "{{ csrf_token() }}", status: status },
                        success: function(res) {
                            $('#modal-detail-izin').modal('hide');
                            Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
                            tableApproval.ajax.reload(null, false);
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