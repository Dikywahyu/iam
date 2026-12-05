@extends('layouts.app')

@section('title', 'Manajemen Unit Kerja')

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

    /* Penataan Child Row (Accordion di Bawah saat layar kecil) */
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
        align-items: flex-start !important;
        gap: 1rem;
    }
    ul.dtr-details > li:last-child {
        border-bottom: none !important;
    }
    ul.dtr-details .dtr-title {
        font-weight: 600 !important;
        color: #5a6a85 !important;
        min-width: 130px;
    }
    ul.dtr-details .dtr-data {
        text-align: right;
        word-break: break-word;
    }
    .dropdown-menu {
        z-index: 1060 !important;
    }
    .unit-detail-block {
        background: var(--bs-tertiary-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 8px;
        padding: 0.9rem 1rem;
        height: 100%;
    }
    .unit-detail-content {
        white-space: pre-line;
        word-break: break-word;
        font-size: 0.875rem;
        line-height: 1.55;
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
                    <h4 class="fw-semibold mb-8">Manajemen Unit Kerja</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">Kepegawaian</li>
                            <li class="breadcrumb-item active" aria-current="page">Unit Kerja</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h4 class="card-title mb-0">Daftar Unit Kerja & Penanggung Jawab</h4>
                    <div class="d-flex align-items-center gap-2">
                        <button id="btn-add" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="ti ti-plus fs-4"></i> <span>Tambah Unit Kerja</span>
                        </button>
                        <button id="btn-reload-table" class="btn btn-primary btn-light-info d-flex align-items-center gap-2">
                            <i class="ti ti-rotate fs-4"></i> <span class="d-none d-md-block">Reload</span>
                        </button>
                    </div>
                </div>

                <!-- Hapus .table-responsive dan .nowrap agar DataTables Responsive bekerja normal -->
                <div class="w-100">
                    <table id="unit_kerja_table" class="table table-striped table-bordered align-middle w-100">
                        <thead>
                            <tr>
                                <th style="width: 28px;"></th>
                                <th>Nama Unit Kerja</th>
                                <th>Kode Unit</th>
                                <th>Penanggung Jawab (Penerima Notif)</th>
                                <th>Profil / Tata Kelola</th>
                                <th class="text-center" style="width: 80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form Tambah / Edit Unit Kerja -->
<div class="modal fade" id="modal-unit-kerja" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form id="form-unit-kerja">
            @csrf
            <input type="hidden" name="id" id="input_unit_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">Tambah Unit Kerja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-semibold">Nama Unit Kerja <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_unit" id="input_nama_unit" required placeholder="Contoh: Biro Administrasi Akademik (BAAK)">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Kode Unit (Opsional)</label>
                            <input type="text" class="form-control" name="kode_unit" id="input_kode_unit" placeholder="Contoh: BAAK-01">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Penanggung Jawab (Bisa pilih lebih dari 1)</label>
                        <select class="form-select select2" name="penanggung_jawab[]" id="input_penanggung_jawab" multiple="multiple" style="width: 100%;" required>
                        </select>
                        <small class="text-muted">User yang dipilih akan otomatis menerima notifikasi pengajuan cuti/perizinan dari unit ini.</small>
                    </div>

                    <hr class="my-3">
                    <h6 class="fw-bold text-primary mb-3"><i class="ti ti-file-description me-1"></i>Uraian Tata Kelola & OTK Unit Kerja</h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">1. Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" id="input_deskripsi" rows="3" placeholder="Gambaran umum dan peran unit kerja..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">2. Azas Peraturan (Pertor)</label>
                            <textarea class="form-control" name="azas_peraturan" id="input_azas_peraturan" rows="3" placeholder="Nomor/uraian Peraturan Rektor (Pertor) atau dasar hukum..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">3. Tugas</label>
                            <textarea class="form-control" name="tugas" id="input_tugas" rows="4" placeholder="Rincian tugas pokok unit kerja..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">4. Fungsi</label>
                            <textarea class="form-control" name="fungsi" id="input_fungsi" rows="4" placeholder="Rincian fungsi penyelenggaraan unit kerja..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">5. Wewenang</label>
                            <textarea class="form-control" name="wewenang" id="input_wewenang" rows="3" placeholder="Kewenangan pengambilan keputusan atau eksekusi..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">6. Tanggung Jawab</label>
                            <textarea class="form-control" name="tanggung_jawab" id="input_tanggung_jawab" rows="3" placeholder="Pertanggungjawaban kinerja dan pelaporan unit..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">7. Hubungan Kerja</label>
                            <textarea class="form-control" name="hubungan_kerja" id="input_hubungan_kerja" rows="3" placeholder="Garis koordinasi internal/eksternal antar unit kerja..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-save">Simpan Unit Kerja</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Profil & OTK Unit Kerja -->
<div class="modal fade" id="modal-detail-unit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light-primary">
                <div>
                    <h5 class="modal-title fw-bold mb-1" id="detail-nama-unit">-</h5>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="badge bg-primary-subtle text-primary" id="detail-kode-unit">-</span>
                        <div id="detail-pj-badges" class="d-flex flex-wrap gap-1"></div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start">
                <div class="row g-3" id="detail-unit-fields"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-warning text-dark" id="btn-detail-to-edit">
                    <i class="ti ti-edit me-1"></i> Edit Unit Kerja
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Daftar Karyawan / Anggota Unit Kerja -->
<div class="modal fade" id="modal-anggota-unit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light-info">
                <h5 class="modal-title fw-semibold">Daftar Karyawan Unit Kerja: <span id="label-nama-unit" class="text-primary"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="w-100">
                    <table class="table table-striped table-bordered align-middle w-100" id="table-anggota-list">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 25px;"></th>
                                <th class="text-center" width="8%">No</th>
                                <th>Nama Karyawan</th>
                                <th>Email</th>
                                <th>Telepon</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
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
        const unitFieldsMeta = [
            { key: 'deskripsi', label: '1. Deskripsi', col: 'col-md-6' },
            { key: 'azas_peraturan', label: '2. Azas Peraturan (Pertor)', col: 'col-md-6' },
            { key: 'tugas', label: '3. Tugas', col: 'col-md-6' },
            { key: 'fungsi', label: '4. Fungsi', col: 'col-md-6' },
            { key: 'wewenang', label: '5. Wewenang', col: 'col-md-6' },
            { key: 'tanggung_jawab', label: '6. Tanggung Jawab', col: 'col-md-6' },
            { key: 'hubungan_kerja', label: '7. Hubungan Kerja', col: 'col-12' },
        ];
        let unitCache = {};

        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // Inisialisasi Select2 Multiple di dalam Modal
        $('#input_penanggung_jawab').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#modal-unit-kerja'),
            placeholder: "Pilih Penanggung Jawab...",
            allowClear: true,
            width: '100%'
        });

        // 1. Inisialisasi DataTable Utama (Unit Kerja)
        var table = $('#unit_kerja_table').DataTable({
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
            ajax: {
                url: "{{ route('kepegawaian.unit_kerja.data') }}",
                type: "GET",
                dataSrc: function(res) {
                    const rows = res.data || [];
                    unitCache = {};
                    rows.forEach(item => { unitCache[item.id] = item; });
                    return rows;
                }
            },
            columns: [
                // 0. Kolom Tombol (+) Responsive
                {
                    data: null,
                    defaultContent: '',
                    className: 'dtr-control',
                    orderable: false,
                    searchable: false,
                    width: '28px'
                },
                // 1. Nama Unit Kerja (Selalu tampil di mobile)
                {
                    data: 'nama_unit',
                    responsivePriority: 1,
                    render: function(val) {
                        return `<h6 class="fw-semibold mb-0 text-wrap">${escapeHtml(val)}</h6>`;
                    }
                },
                // 2. Kode Unit (Otomatis sembunyi ke accordion di layar sempit)
                {
                    data: 'kode_unit',
                    responsivePriority: 4,
                    render: function(val) {
                        return val ? `<code>${escapeHtml(val)}</code>` : '<span class="text-muted">-</span>';
                    }
                },
                // 3. Penanggung Jawab
                {
                    data: 'penanggung_jawab',
                    responsivePriority: 3,
                    render: function(pjList) {
                        if (!pjList || pjList.length === 0) {
                            return `<span class="badge bg-warning-subtle text-warning fw-semibold">Belum ada penanggung jawab</span>`;
                        }
                        let badges = pjList.map(pj => `<span class="badge bg-primary-subtle text-primary fw-semibold me-1 mb-1">${escapeHtml(pj.name)}</span>`);
                        return `<div class="d-flex flex-wrap">${badges.join('')}</div>`;
                    }
                },
                // 4. Kelengkapan Profil / Tata Kelola (7 Aspek)
                {
                    data: null,
                    responsivePriority: 5,
                    render: function(data) {
                        const filledCount = unitFieldsMeta.filter(f => (data[f.key] || '').trim() !== '').length;
                        const badgeClass = filledCount === 7
                            ? 'bg-success-subtle text-success'
                            : (filledCount > 0 ? 'bg-info-subtle text-info' : 'bg-secondary-subtle text-secondary');
                        return `
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge ${badgeClass} fw-semibold">${filledCount}/7 Terisi</span>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-detail" data-id="${data.id}">
                                    <i class="ti ti-eye me-1"></i>Detail
                                </button>
                            </div>`;
                    }
                },
                // 5. Aksi (Selalu tampil di mobile)
                {
                    data: null,
                    responsivePriority: 2,
                    orderable: false,
                    searchable: false,
                    className: 'text-center',
                    render: function(data) {
                        return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-dots-vertical fs-6"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center gap-3 btn-detail" data-id="${data.id}">
                                        <i class="fs-4 ti ti-file-description text-primary"></i> Detail Tata Kelola
                                    </button>
                                </li>
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center gap-3 btn-anggota" 
                                        data-id="${data.id}" 
                                        data-unit="${escapeHtml(data.nama_unit)}">
                                        <i class="fs-4 ti ti-users text-info"></i> Anggota Unit
                                    </button>
                                </li>
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center gap-3 btn-edit" data-id="${data.id}">
                                        <i class="fs-4 ti ti-edit"></i> Edit
                                    </button>
                                </li>
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center gap-3 text-danger btn-delete" data-id="${data.id}">
                                        <i class="fs-4 ti ti-trash"></i> Hapus
                                    </button>
                                </li>
                            </ul>
                        </div>`;
                    }
                }
            ],
            language: {
                search: "",
                searchPlaceholder: "Cari unit kerja...",
                lengthMenu: "_MENU_",
            }
        });

        // Recalculate Responsive saat layar di-resize atau sidebar di-toggle
        $(window).on('resize', function () {
            table.columns.adjust().responsive.recalc();
        });

        var anggotaTable = null;
        var currentUnitId = null;

        // 2. Tombol Aksi: Buka Modal Anggota Unit
        $(document).on('click', '.btn-anggota', function() {
            currentUnitId = $(this).data('id');
            let unitName = $(this).data('unit');

            $('#label-nama-unit').text(unitName);
            $('#modal-anggota-unit').modal('show');
        });

        // Inisialisasi DataTable Anggota SETELAH modal tampil agar perhitungan lebar kolom responsive akurat
        $('#modal-anggota-unit').on('shown.bs.modal', function () {
            if (!currentUnitId) return;

            if (anggotaTable !== null) {
                anggotaTable.destroy();
                $('#table-anggota-list tbody').empty();
            }

            anggotaTable = $('#table-anggota-list').DataTable({
                autoWidth: false,
                responsive: {
                    details: {
                        type: 'column',
                        target: 0
                    }
                },
                processing: true,
                serverSide: false,
                pageLength: 5,
                lengthMenu: [5, 10, 25],
                ajax: {
                    url: `/kepegawaian/unit-kerja/${currentUnitId}/karyawan`,
                    type: "GET",
                    dataSrc: 'data'
                },
                columns: [
                    {
                        data: null,
                        defaultContent: '',
                        className: 'dtr-control',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: null,
                        className: 'text-center',
                        orderable: false,
                        responsivePriority: 3,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        data: null,
                        responsivePriority: 1,
                        render: function(data) {
                            let fullName = `${data.first_name} ${data.last_name || ''}`.trim();
                            let avatar = `https://ui-avatars.com/api/?name=${encodeURIComponent(fullName)}&background=0085db&color=fff`;
                            return `
                            <div class="d-flex align-items-center">
                                <img src="${avatar}" class="rounded-circle me-2 flex-shrink-0" width="30" height="30" />
                                <span class="fw-semibold text-wrap">${fullName}</span>
                            </div>`;
                        }
                    },
                    {
                        data: 'email',
                        responsivePriority: 2,
                        render: function(val) {
                            return val ? `<span class="text-muted">${val}</span>` : '<span class="text-muted">-</span>';
                        }
                    },
                    {
                        data: 'phone',
                        responsivePriority: 4,
                        render: function(val) {
                            return val ? val : '<span class="text-muted">-</span>';
                        }
                    }
                ],
                language: {
                    search: "",
                    searchPlaceholder: "Cari nama/email...",
                    lengthMenu: "_MENU_",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data tersedia",
                    zeroRecords: "Tidak ditemukan karyawan yang cocok"
                }
            });

            anggotaTable.columns.adjust().responsive.recalc();
        });

        // 3. Fungsi untuk memuat opsi user ke dalam Select2
        function loadUserSelectOptions(selectedPjIds = []) {
            $.ajax({
                url: "{{ route('kepegawaian.unit_kerja.users') }}",
                type: "GET",
                success: function(res) {
                    let select = $('#input_penanggung_jawab');
                    select.empty();

                    if (res.data && res.data.length > 0) {
                        res.data.forEach(user => {
                            let option = new Option(`${user.name} (${user.email})`, user.id, false, false);
                            select.append(option);
                        });
                    }

                    select.val(selectedPjIds).trigger('change');
                }
            });
        }

        // 4. Tombol Tambah Unit Kerja
        $('#btn-add').click(function() {
            $('#form-unit-kerja')[0].reset();
            $('#input_unit_id').val('');
            $('#modal-title').text('Tambah Unit Kerja');
            $('#input_penanggung_jawab').val(null).trigger('change');
            loadUserSelectOptions([]);
            $('#modal-unit-kerja').modal('show');
        });

        function openEditModal(unit) {
            if (!unit) return;
            const pjIds = unit.penanggung_jawab ? unit.penanggung_jawab.map(p => p.id) : [];

            $('#modal-title').text('Edit Unit Kerja');
            $('#input_unit_id').val(unit.id);
            $('#input_nama_unit').val(unit.nama_unit || '');
            $('#input_kode_unit').val(unit.kode_unit || '');
            unitFieldsMeta.forEach(f => {
                $(`#input_${f.key}`).val(unit[f.key] || '');
            });

            loadUserSelectOptions(pjIds);
            $('#modal-unit-kerja').modal('show');
        }

        // 5. Tombol Edit Unit Kerja
        $(document).on('click', '.btn-edit', function() {
            const unit = unitCache[$(this).data('id')];
            openEditModal(unit);
        });

        // 5b. Tombol Detail Tata Kelola Unit Kerja
        let detailUnitId = null;
        $(document).on('click', '.btn-detail', function() {
            const unit = unitCache[$(this).data('id')];
            if (!unit) return;

            detailUnitId = unit.id;
            $('#detail-nama-unit').text(unit.nama_unit || '-');
            $('#detail-kode-unit').text(unit.kode_unit ? `Kode: ${unit.kode_unit}` : 'Tanpa Kode');

            const pjList = unit.penanggung_jawab || [];
            if (pjList.length > 0) {
                $('#detail-pj-badges').html(pjList.map(pj =>
                    `<span class="badge bg-info-subtle text-info">${escapeHtml(pj.name)}</span>`
                ).join(''));
            } else {
                $('#detail-pj-badges').html('<span class="badge bg-warning-subtle text-warning">Belum ada penanggung jawab</span>');
            }

            const detailHtml = unitFieldsMeta.map(f => {
                const rawVal = (unit[f.key] || '').trim();
                const body = rawVal
                    ? `<div class="unit-detail-content text-body">${escapeHtml(rawVal)}</div>`
                    : `<div class="text-muted fst-italic fs-2">Belum diisi.</div>`;
                return `
                    <div class="${f.col}">
                        <div class="unit-detail-block">
                            <div class="fw-bold text-primary fs-3 mb-2">${f.label}</div>
                            ${body}
                        </div>
                    </div>`;
            }).join('');

            $('#detail-unit-fields').html(detailHtml);
            $('#modal-detail-unit').modal('show');
        });

        $('#btn-detail-to-edit').on('click', function() {
            const unit = unitCache[detailUnitId];
            $('#modal-detail-unit').modal('hide');
            setTimeout(() => openEditModal(unit), 250);
        });

        // 6. Submit Form Store / Update
        $('#form-unit-kerja').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('kepegawaian.unit_kerja.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $('#modal-unit-kerja').modal('hide');
                    Swal.fire({ title: 'Berhasil!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Terjadi kesalahan.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    }
                    Swal.fire({ title: 'Gagal', html: msg, icon: 'error' });
                }
            });
        });

        // 7. Tombol Hapus Unit Kerja
        $(document).on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Hapus Unit Kerja?',
                text: "Data relasi penanggung jawab akan dilepas!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/kepegawaian/unit-kerja/${id}`,
                        type: "DELETE",
                        data: { "_token": "{{ csrf_token() }}" },
                        success: function(res) {
                            Swal.fire({ title: 'Terhapus!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                            table.ajax.reload(null, false);
                        }
                    });
                }
            });
        });

        // 8. Reload Table
        $('#btn-reload-table').on('click', function() {
            table.ajax.reload(null, false);
        });
    });
</script>
@endpush