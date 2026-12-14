@extends('layouts.app')

@section('title', 'Pelaporan Realisasi & Bukti Akreditasi')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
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
        min-width: 150px;
    }
    ul.dtr-details .dtr-data {
        text-align: right;
    }
    .dropdown-menu { z-index: 1060 !important; }
    .swal2-container { z-index: 2000 !important; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Laporan Realisasi Program, Serapan & Bukti Akreditasi</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('rektor.dashboard') }}">Rektorat</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Realisasi & Bukti</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h4 class="card-title mb-0">Log Pelaporan Progres Unit Kerja</h4>
                <div class="d-flex gap-2">
                    <button type="button" id="btn-add-realization" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-upload fs-4"></i> <span>Input Laporan Realisasi</span>
                    </button>
                    <button type="button" id="btn-reload" class="btn btn-light-info text-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="w-100 overflow-hidden">
                <table id="realizations_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th style="width: 25px;"></th>
                            <th>Periode</th>
                            <th>Unit & Program Kerja</th>
                            <th>Capaian Fisik</th>
                            <th>Serapan Anggaran</th>
                            <th>Dokumen Bukti (Akreditasi)</th>
                            <th>Uraian & Kendala</th>
                            <th>Verifikasi LPM</th>
                            <th class="text-center" style="width: 60px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Input Realisasi + Dynamic Multi-Evidence Repeater --}}
<div class="modal fade" id="modal-realization" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <form id="form-realization" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Input Realisasi & Unggah Dokumen Bukti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Pilih Target Program Unit <span class="text-danger">*</span></label>
                            <select class="form-select select2" name="program_unit_target_id" id="input_target_id" style="width: 100%;" required></select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Bulan Pelaporan <span class="text-danger">*</span></label>
                            <select class="form-select" name="period_month" required>
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $m == date('n') ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Triwulan <span class="text-danger">*</span></label>
                            <select class="form-select" name="period_quarter" required>
                                <option value="1">Triwulan 1 (Q1)</option>
                                <option value="2">Triwulan 2 (Q2)</option>
                                <option value="3">Triwulan 3 (Q3)</option>
                                <option value="4">Triwulan 4 (Q4)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tarik dari Rencana Kerja Unit (Opsional)</label>
                        <select class="form-select" name="action_plan_id" id="input_action_plan_id">
                            <option value="">-- Tidak ditautkan ke rencana kerja tertentu --</option>
                        </select>
                        <small class="text-muted">Pilih rencana kerja agar realisasi tercatat pada log rencana kerja &amp; pelaksana terkait.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nilai Capaian Fisik Periode Ini <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" name="achieved_value" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Anggaran Terserap (Rp)</label>
                            <input type="number" step="1" class="form-control" name="budget_absorbed" value="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Uraian Capaian & Output Kegiatan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="achievement_notes" rows="2" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kendala / Hambatan di Lapangan</label>
                            <textarea class="form-control" name="obstacles" rows="2"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Rencana Tindak Lanjut</label>
                            <textarea class="form-control" name="follow_up_plan" rows="2"></textarea>
                        </div>
                    </div>

                    {{-- Repeater Dokumen Bukti Akreditasi --}}
                    <div class="border rounded p-3 bg-light-subtle">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-primary mb-0"><i class="ti ti-paperclip me-1"></i>Dokumen Bukti & Penanda Akreditasi BAN-PT/LAM</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-evidence-row">
                                <i class="ti ti-plus"></i> Tambah Lampiran Bukti
                            </button>
                        </div>
                        <div id="evidences-container"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-save-realization">Simpan Laporan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });

    $('#input_target_id').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-realization'), width: '100%' });

    let evidenceIndex = 0;
    const evidenceTypeOptions = `
        @foreach($evidenceTypes as $et)
            <option value="{{ $et->id }}">{{ $et->name }}</option>
        @endforeach
    `;

    function addEvidenceRow() {
        let idx = evidenceIndex++;
        $('#evidences-container').append(`
            <div class="row g-2 mb-2 pb-2 border-bottom evidence-row">
                <div class="col-md-2">
                    <select class="form-select form-select-sm" name="evidences[${idx}][evidence_type_id]" required>${evidenceTypeOptions}</select>
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control form-control-sm" name="evidences[${idx}][document_title]" placeholder="Judul Dokumen *" required>
                </div>
                <div class="col-md-3">
                    <input type="file" class="form-control form-control-sm" name="evidences[${idx}][file]">
                </div>
                <div class="col-md-2">
                    <input type="url" class="form-control form-control-sm" name="evidences[${idx}][external_url]" placeholder="URL Link (Opsional)">
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <input type="text" class="form-control form-control-sm" name="evidences[${idx}][accreditation_standard_tag]" placeholder="Tag Kriteria BAN-PT">
                    <button type="button" class="btn btn-sm btn-light-danger text-danger btn-remove-ev"><i class="ti ti-x"></i></button>
                </div>
            </div>`);
    }

    $('#btn-add-evidence-row').click(() => addEvidenceRow());
    $(document).on('click', '.btn-remove-ev', function() { $(this).closest('.evidence-row').remove(); });

    function loadTargetOptions() {
        $.get("{{ route('rektor.ajax.targets.index') }}", function(res) {
            let sel = $('#input_target_id');
            sel.empty().append('<option value="">Pilih Target Program Unit...</option>');
            (res.data || []).forEach(t => {
                sel.append(new Option(`[${t.unit_kerja?.nama_unit}] ${t.rector_program?.code} - ${t.rector_program?.title}`, t.id));
            });
        });
    }

    let table = $('#realizations_table').DataTable({
        autoWidth: false,
        processing: true,
        responsive: {
            details: {
                type: 'column',
                target: 0
            }
        },
        ajax: {
            url: "{{ route('rektor.ajax.realizations.index') }}",
            dataSrc: res => res.data || []
        },
        columns: [
            { data: null, defaultContent: '', className: 'dtr-control', orderable: false, searchable: false, width: '25px' },
            {
                data: null,
                render: row => `<span class="fw-semibold">Bulan ${row.period_month}</span><br><small class="text-muted">Triwulan ${row.period_quarter}</small>`
            },
            {
                data: null,
                render: row => `
                    <span class="badge bg-primary-subtle text-primary mb-1">${row.program_unit_target?.unit_kerja?.nama_unit || '-'}</span>
                    <div class="fw-semibold">${row.program_unit_target?.rector_program?.title || '-'}</div>`
            },
            { data: 'achieved_value', render: val => `<strong>${Number(val).toLocaleString('id-ID')}</strong>` },
            { data: 'budget_absorbed', render: val => 'Rp ' + Number(val || 0).toLocaleString('id-ID') },
            {
                data: 'evidences',
                render: list => {
                    if (!list || !list.length) return '<span class="text-muted fs-2">Tidak ada lampiran</span>';
                    return list.map(ev => {
                        let link = ev.file_path ? `/storage/${ev.file_path}` : (ev.external_url || '#');
                        let tag = ev.accreditation_standard_tag ? `<span class="badge bg-info-subtle text-info ms-1">${ev.accreditation_standard_tag}</span>` : '';
                        return `<div class="mb-1"><a href="${link}" target="_blank" class="fs-2 text-decoration-underline"><i class="ti ti-file-text me-1"></i>${ev.document_title}</a>${tag}</div>`;
                    }).join('');
                }
            },
            {
                data: null,
                className: 'none',
                render: row => `
                    <div class="text-start">
                        <div><strong>Capaian:</strong> ${row.achievement_notes || '-'}</div>
                        <div class="text-danger mt-1"><strong>Kendala:</strong> ${row.obstacles || '-'}</div>
                        <div class="text-success mt-1"><strong>Tindak Lanjut:</strong> ${row.follow_up_plan || '-'}</div>
                    </div>`
            },
            {
                data: null,
                render: row => row.verification_status
                    ? `<span class="badge text-white" style="background-color:${row.verification_status.color_hex || '#64748b'}">${row.verification_status.name}</span>`
                    : '<span class="badge bg-warning-subtle text-warning">Menunggu Verifikasi</span>'
            },
            {
                data: null, orderable: false, searchable: false, className: 'text-center',
                render: row => `
                    <div class="dropdown dropstart">
                        <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                        <ul class="dropdown-menu">
                            <li><button type="button" class="dropdown-item text-success btn-verify" data-id="${row.id}"><i class="ti ti-shield-check me-2"></i>Verifikasi LPM</button></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><button type="button" class="dropdown-item text-danger btn-delete" data-id="${row.id}"><i class="ti ti-trash me-2"></i>Hapus</button></li>
                        </ul>
                    </div>`
            }
        ],
        language: { search: "", searchPlaceholder: "Cari laporan realisasi..." }
    });

    $(window).on('resize', function () {
        table.columns.adjust().responsive.recalc();
    });

    $('#input_target_id').on('change', function() {
        let targetId = $(this).val();
        let sel = $('#input_action_plan_id');
        sel.empty().append('<option value="">-- Tidak ditautkan ke rencana kerja tertentu --</option>');
        if (!targetId) return;
        $.get("{{ route('rektor.ajax.action-plans.index') }}", { program_unit_target_id: targetId }, function(res) {
            (res.data || []).forEach(p => {
                let picLabel = p.pic_user ? ` [Pelaksana: ${p.pic_user.name}]` : '';
                sel.append(new Option(`${p.activity_name}${picLabel}`, p.id));
            });
        });
    });

    $('#btn-add-realization').click(function() {
        $('#form-realization')[0].reset();
        $('#evidences-container').empty();
        addEvidenceRow();
        loadTargetOptions();
        $('#modal-realization').modal('show');
    });

    $('#form-realization').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        let btn = $('#btn-save-realization');
        btn.prop('disabled', true).text('Mengunggah...');

        $.ajax({
            url: "{{ route('rektor.ajax.realizations.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: res => {
                $('#modal-realization').modal('hide');
                Toast.fire({ icon: 'success', title: res.message });
                table.ajax.reload(null, false);
            },
            error: xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal mengunggah laporan', 'error'),
            complete: () => btn.prop('disabled', false).text('Simpan Laporan')
        });
    });

    $(document).on('click', '.btn-verify', function() {
        let id = $(this).data('id');
        let verifOptions = `
            @foreach($verificationStatuses as $vs)
                <option value="{{ $vs->id }}">{{ $vs->name }}</option>
            @endforeach
        `;

        Swal.fire({
            title: 'Verifikasi Audit Mutu (LPM)',
            html: `<select id="sw-verif-status" class="form-select">${verifOptions}</select>`,
            showCancelButton: true,
            confirmButtonText: 'Simpan Status',
            preConfirm: () => ({ verification_status_id: document.getElementById('sw-verif-status').value })
        }).then(res => {
            if (res.isConfirmed) {
                $.post("{{ route('rektor.ajax.realizations.verify', ':id') }}".replace(':id', id), res.value)
                    .done(r => { Toast.fire({ icon: 'success', title: r.message }); table.ajax.reload(null, false); });
            }
        });
    });

    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Laporan Realisasi?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
        }).then(res => {
            if (res.isConfirmed) {
                $.ajax({
                    url: "{{ route('rektor.ajax.realizations.destroy', ':id') }}".replace(':id', id), type: 'DELETE',
                    success: r => { Toast.fire({ icon: 'success', title: r.message }); table.ajax.reload(null, false); }
                });
            }
        });
    });

    $('#btn-reload').click(() => table.ajax.reload(null, false));
});
</script>
@endpush