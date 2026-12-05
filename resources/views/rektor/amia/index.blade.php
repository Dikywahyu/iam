@extends('layouts.app')

@section('title', 'Audit Mutu Internal Akademik (AMIA)')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" />
<style>
    .dropdown-menu { z-index: 1060 !important; }
    .swal2-container { z-index: 2000 !important; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    {{-- Breadcrumb --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Audit Mutu Internal Akademik (AMIA) & PTK</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('rektor.dashboard') }}">Rektorat</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Audit Mutu (AMIA)</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>

    {{-- Navigasi Tab Siklus AMIA --}}
    <ul class="nav nav-pills mb-4 gap-2" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#tab-findings" role="tab">
                <i class="ti ti-clipboard-check me-1"></i> Kertas Kerja Temuan & PTK
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#tab-assignments" role="tab">
                <i class="ti ti-users-group me-1"></i> Penugasan Auditor
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#tab-periods" role="tab">
                <i class="ti ti-calendar-event me-1"></i> Periode Audit & RTM
            </a>
        </li>
    </ul>

    <div class="tab-content">
        {{-- ================================================================= --}}
        {{-- TAB 1: KERTAS KERJA TEMUAN AUDIT & PTK                            --}}
        {{-- ================================================================= --}}
        <div class="tab-pane fade show active" id="tab-findings" role="tabpanel">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h4 class="card-title mb-0 me-2">Daftar Temuan Audit & PTK</h4>
                            <select id="filter_finding_period" class="form-select form-select-sm" style="width: 210px;">
                                <option value="">Semua Periode Audit</option>
                                @foreach($auditPeriods as $ap)
                                    <option value="{{ $ap->id }}">{{ $ap->code }} - {{ $ap->name }}</option>
                                @endforeach
                            </select>
                            <select id="filter_finding_unit" class="form-select form-select-sm" style="width: 210px;">
                                <option value="">Semua Unit Teraudit</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button" id="btn-add-finding" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="ti ti-plus fs-4"></i> <span>Catat Temuan Audit</span>
                        </button>
                    </div>

                    <div class="w-100 overflow-hidden">
                        <table id="findings_table" class="table table-striped table-bordered align-middle w-100">
                            <thead>
                                <tr>
                                    <th>Unit & Standar</th>
                                    <th>Kategori</th>
                                    <th>Uraian Temuan (PLOR)</th>
                                    <th>Akar Masalah & PTK (Auditee)</th>
                                    <th>Status PTK</th>
                                    <th class="text-center" style="width: 70px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- TAB 2: PENUGASAN AUDITOR VS AUDITEE                               --}}
        {{-- ================================================================= --}}
        <div class="tab-pane fade" id="tab-assignments" role="tabpanel">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h4 class="card-title mb-0">Plotting Tim Auditor Mutu Internal</h4>
                        <button type="button" id="btn-add-assignment" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="ti ti-user-plus fs-4"></i> <span>Tugaskan Auditor</span>
                        </button>
                    </div>

                    <div class="w-100 overflow-hidden">
                        <table id="assignments_table" class="table table-striped table-bordered align-middle w-100">
                            <thead>
                                <tr>
                                    <th>Periode Audit</th>
                                    <th>Unit Teraudit (Auditee)</th>
                                    <th>Nama Auditor</th>
                                    <th>Peran</th>
                                    <th>No. SK & Jadwal Visitasi</th>
                                    <th class="text-center" style="width: 60px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- TAB 3: PERIODE AUDIT & NOTULENSI RTM                              --}}
        {{-- ================================================================= --}}
        <div class="tab-pane fade" id="tab-periods" role="tabpanel">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h4 class="card-title mb-0">Siklus Pelaksanaan AMIA & RTM</h4>
                        <button type="button" id="btn-add-period" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="ti ti-plus fs-4"></i> <span>Tambah Periode Audit</span>
                        </button>
                    </div>

                    <div class="w-100 overflow-hidden">
                        <table id="periods_table" class="table table-striped table-bordered align-middle w-100">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Siklus Audit</th>
                                    <th>Jadwal Audit</th>
                                    <th>Tanggal RTM</th>
                                    <th class="text-center">Jumlah Temuan</th>
                                    <th class="text-center" style="width: 70px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 1: TAMBAH TEMUAN AUDIT --}}
<div class="modal fade" id="modal-finding" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-finding">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Catat Temuan Audit Mutu (Auditor)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Periode Audit <span class="text-danger">*</span></label>
                            <select class="form-select" name="amia_audit_period_id" required>
                                @foreach($auditPeriods as $ap)
                                    <option value="{{ $ap->id }}">{{ $ap->code }} - {{ $ap->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Unit Teraudit (Auditee) <span class="text-danger">*</span></label>
                            <select class="form-select select2-finding" name="unit_kerja_id" id="finding_unit_id" style="width: 100%;" required>
                                <option value="">Pilih Unit Kerja...</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Target Program Kerja Terkait (Opsional)</label>
                            <select class="form-select select2-finding" name="program_unit_target_id" id="finding_target_id" style="width: 100%;">
                                <option value="">-- Umum / Lintas Program --</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kategori Temuan <span class="text-danger">*</span></label>
                            <select class="form-select" name="finding_category_id" required>
                                @foreach($findingCats as $fc)
                                    <option value="{{ $fc->id }}">{{ $fc->name }} ({{ $fc->code }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Uraian Temuan (Problem, Location, Objective, Reference) <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="finding_description" rows="3" required placeholder="Jelaskan ketidaksesuaian atau observasi secara objektif..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Batas Waktu Perbaikan (PTK)</label>
                            <input type="date" class="form-control" name="correction_deadline">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Status Awal PTK</label>
                            <select class="form-select" name="ptk_status_id">
                                @foreach($ptkStatuses as $ps)
                                    <option value="{{ $ps->id }}">{{ $ps->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Temuan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL 2: TANGGAPAN PTK & AKAR MASALAH (AUDITEE) --}}
<div class="modal fade" id="modal-respond-ptk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-respond-ptk">
            @csrf
            <input type="hidden" id="respond_finding_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tanggapan PTK & Analisis Akar Masalah (Auditee)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning-subtle border mb-3">
                        <div class="fs-2 fw-bold text-warning">Uraian Temuan Auditor:</div>
                        <div id="respond_finding_text" class="text-dark mt-1"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Analisis Akar Masalah (Root Cause Analysis) <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="root_cause_analysis" id="input_root_cause" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rencana Tindakan Koreksi (Jangka Pendek) <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="corrective_action_plan" id="input_corrective" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rencana Tindakan Pencegahan (Jangka Panjang)</label>
                        <textarea class="form-control" name="preventive_action_plan" id="input_preventive" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Update Status PTK</label>
                        <select class="form-select" name="ptk_status_id" id="input_respond_status">
                            @foreach($ptkStatuses as $ps)
                                <option value="{{ $ps->id }}">{{ $ps->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim Tanggapan PTK</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL 3: PENUGASAN AUDITOR --}}
<div class="modal fade" id="modal-assignment" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-assignment">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tugaskan Auditor Mutu Internal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Periode Audit <span class="text-danger">*</span></label>
                        <select class="form-select" name="amia_audit_period_id" required>
                            @foreach($auditPeriods as $ap)
                                <option value="{{ $ap->id }}">{{ $ap->code }} - {{ $ap->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Unit Teraudit (Auditee) <span class="text-danger">*</span></label>
                        <select class="form-select select2-assign" name="unit_kerja_id" style="width: 100%;" required>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Auditor <span class="text-danger">*</span></label>
                        <select class="form-select select2-assign" name="auditor_user_id" style="width: 100%;" required>
                            @foreach($users as $usr)
                                <option value="{{ $usr->id }}">{{ $usr->name }} ({{ $usr->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Peran Tim <span class="text-danger">*</span></label>
                            <select class="form-select" name="auditor_role" required>
                                <option value="Ketua Auditor">Ketua Auditor</option>
                                <option value="Anggota Auditor">Anggota Auditor</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Visitasi</label>
                            <input type="date" class="form-control" name="visit_date">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor SK Penugasan</label>
                        <input type="text" class="form-control" name="sk_assignment_number" placeholder="Contoh: SK/LPM/012/2026">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Penugasan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL 4: TAMBAH / EDIT PERIODE AUDIT & RTM --}}
<div class="modal fade" id="modal-period" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-period">
            @csrf
            <input type="hidden" id="edit_period_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-period-title">Periode Audit AMIA & RTM</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Periode Renstra <span class="text-danger">*</span></label>
                        <select class="form-select" name="renstra_period_id" id="period_renstra_id" required>
                            @foreach($renstraPeriods as $rp)
                                <option value="{{ $rp->id }}" {{ $rp->is_active ? 'selected' : '' }}>{{ $rp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <label class="form-label fw-semibold">Kode Audit <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="code" id="period_code" placeholder="AMIA-2026-1" required>
                        </div>
                        <div class="col-md-7 mb-3">
                            <label class="form-label fw-semibold">Nama Siklus Audit <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="period_name" placeholder="AMI Ganjil 2026/2027" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Mulai Audit <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="audit_start_date" id="period_start" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Selesai Audit <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="audit_end_date" id="period_end" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Rapat Tinjauan Manajemen (RTM)</label>
                        <input type="date" class="form-control" name="rtm_date" id="period_rtm_date">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ringkasan Keputusan / Notulensi RTM</label>
                        <textarea class="form-control" name="rtm_minutes_summary" id="period_rtm_summary" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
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
<script>
$(document).ready(function() {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });

    $('.select2-finding').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-finding'), width: '100%' });
    $('.select2-assign').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-assignment'), width: '100%' });

    // Load target unit secara dinamis saat unit teraudit dipilih pada form temuan
    $('#finding_unit_id').change(function() {
        let unitId = $(this).val();
        let sel = $('#finding_target_id');
        sel.empty().append('<option value="">-- Umum / Lintas Program --</option>');
        if (!unitId) return;

        $.get("{{ route('rektor.ajax.targets.index') }}", { unit_kerja_id: unitId }, function(res) {
            (res.data || []).forEach(t => {
                sel.append(new Option(`[${t.rector_program?.code}] ${t.rector_program?.title}`, t.id));
            });
        });
    });

    // 1. TABEL TEMUAN & PTK
    let findingsTable = $('#findings_table').DataTable({
        autoWidth: false, processing: true,
        ajax: {
            url: "{{ route('rektor.ajax.amia.findings.index') }}",
            data: function(d) {
                d.amia_audit_period_id = $('#filter_finding_period').val();
                d.unit_kerja_id = $('#filter_finding_unit').val();
            },
            dataSrc: res => res.data || []
        },
        columns: [
            {
                data: null,
                render: row => `
                    <span class="badge bg-primary-subtle text-primary mb-1">${row.unit_kerja?.nama_unit || '-'}</span>
                    <div class="fs-2 text-muted">${row.audit_period?.code || ''}</div>
                    <small class="fw-semibold">${row.program_unit_target?.rector_program?.title || 'Audit Umum Unit'}</small>`
            },
            {
                data: null,
                render: row => row.finding_category
                    ? `<span class="badge text-white" style="background-color:${row.finding_category.color_hex || '#64748b'}">${row.finding_category.name}</span>`
                    : '-'
            },
            {
                data: null,
                render: row => `<div>${row.finding_description}</div><small class="text-muted">Auditor: ${row.auditor?.name || '-'}</small>`
            },
            {
                data: null,
                render: row => row.root_cause_analysis
                    ? `<div class="fs-2"><strong>Akar Masalah:</strong> ${row.root_cause_analysis}</div><div class="fs-2 text-success mt-1"><strong>Koreksi:</strong> ${row.corrective_action_plan || '-'}</div>`
                    : '<span class="text-muted fst-italic fs-2">Belum ada tanggapan PTK</span>'
            },
            {
                data: null,
                render: row => row.ptk_status
                    ? `<span class="badge text-white" style="background-color:${row.ptk_status.color_hex || '#64748b'}">${row.ptk_status.name}</span>`
                    : '<span class="badge bg-secondary-subtle text-secondary">Open</span>'
            },
            {
                data: null, orderable: false, className: 'text-center',
                render: row => {
                    let json = encodeURIComponent(JSON.stringify(row));
                    return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><button type="button" class="dropdown-item text-primary btn-respond-ptk" data-json="${json}"><i class="ti ti-edit me-2"></i>Isi Tanggapan PTK (Auditee)</button></li>
                                <li><button type="button" class="dropdown-item text-success btn-close-finding" data-id="${row.id}"><i class="ti ti-circle-check me-2"></i>Verifikasi & Tutup (Auditor)</button></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><button type="button" class="dropdown-item text-danger btn-del-finding" data-id="${row.id}"><i class="ti ti-trash me-2"></i>Hapus</button></li>
                            </ul>
                        </div>`;
                }
            }
        ]
    });

    $('#filter_finding_period, #filter_finding_unit').change(() => findingsTable.ajax.reload());
    $('#btn-add-finding').click(() => { $('#form-finding')[0].reset(); $('#modal-finding').modal('show'); });

    $('#form-finding').submit(function(e) {
        e.preventDefault();
        $.post("{{ route('rektor.ajax.amia.findings.store') }}", $(this).serialize())
            .done(res => { $('#modal-finding').modal('hide'); Toast.fire({ icon: 'success', title: res.message }); findingsTable.ajax.reload(null, false); })
            .fail(xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Periksa inputan', 'error'));
    });

    $(document).on('click', '.btn-respond-ptk', function() {
        let data = JSON.parse(decodeURIComponent($(this).data('json')));
        $('#respond_finding_id').val(data.id);
        $('#respond_finding_text').text(data.finding_description);
        $('#input_root_cause').val(data.root_cause_analysis || '');
        $('#input_corrective').val(data.corrective_action_plan || '');
        $('#input_preventive').val(data.preventive_action_plan || '');
        $('#input_respond_status').val(data.ptk_status_id || '');
        $('#modal-respond-ptk').modal('show');
    });

    $('#form-respond-ptk').submit(function(e) {
        e.preventDefault();
        let id = $('#respond_finding_id').val();
        $.post("{{ route('rektor.ajax.amia.findings.respond', ':id') }}".replace(':id', id), $(this).serialize())
            .done(res => { $('#modal-respond-ptk').modal('hide'); Toast.fire({ icon: 'success', title: res.message }); findingsTable.ajax.reload(null, false); });
    });

    $(document).on('click', '.btn-close-finding', function() {
        let id = $(this).data('id');
        let statusOpts = `@foreach($ptkStatuses as $ps)<option value="{{ $ps->id }}">{{ $ps->name }}</option>@endforeach`;
        Swal.fire({
            title: 'Verifikasi Penutupan Temuan',
            html: `
                <div class="text-start">
                    <label class="form-label fs-2 fw-semibold">Status Akhir PTK</label>
                    <select id="sw-close-status" class="form-select mb-2">${statusOpts}</select>
                    <label class="form-label fs-2 fw-semibold">Catatan Verifikasi Auditor *</label>
                    <textarea id="sw-close-notes" class="form-control" rows="3" placeholder="Bukti perbaikan telah sesuai..."></textarea>
                </div>`,
            showCancelButton: true, confirmButtonText: 'Simpan Verifikasi',
            preConfirm: () => {
                let notes = document.getElementById('sw-close-notes').value.trim();
                if (!notes) { Swal.showValidationMessage('Catatan verifikasi wajib diisi!'); return false; }
                return { ptk_status_id: document.getElementById('sw-close-status').value, auditor_closing_notes: notes };
            }
        }).then(res => {
            if (res.isConfirmed) {
                $.post("{{ route('rektor.ajax.amia.findings.close', ':id') }}".replace(':id', id), res.value)
                    .done(r => { Toast.fire({ icon: 'success', title: r.message }); findingsTable.ajax.reload(null, false); });
            }
        });
    });

    $(document).on('click', '.btn-del-finding', function() {
        let id = $(this).data('id');
        $.ajax({
            url: "{{ route('rektor.ajax.amia.findings.destroy', ':id') }}".replace(':id', id), type: 'DELETE',
            success: r => { Toast.fire({ icon: 'success', title: r.message }); findingsTable.ajax.reload(null, false); }
        });
    });

    // 2. TABEL PENUGASAN AUDITOR
    let assignTable = $('#assignments_table').DataTable({
        autoWidth: false, processing: true,
        ajax: { url: "{{ route('rektor.ajax.amia.assignments.index') }}", dataSrc: res => res.data || [] },
        columns: [
            { data: null, render: row => `<code>${row.audit_period?.code || '-'}</code>` },
            { data: null, render: row => `<span class="fw-semibold">${row.unit_kerja?.nama_unit || '-'}</span>` },
            { data: null, render: row => row.auditor?.name || '-' },
            { data: 'auditor_role', render: val => `<span class="badge bg-info-subtle text-info">${val}</span>` },
            { data: null, render: row => `SK: ${row.sk_assignment_number || '-'} <br><small class="text-muted">Visitasi: ${row.visit_date || '-'}</small>` },
            {
                data: null, orderable: false, className: 'text-center',
                render: row => `<button type="button" class="btn btn-sm btn-light-danger text-danger btn-del-assign" data-id="${row.id}"><i class="ti ti-trash"></i></button>`
            }
        ]
    });

    $('#btn-add-assignment').click(() => { $('#form-assignment')[0].reset(); $('#modal-assignment').modal('show'); });
    $('#form-assignment').submit(function(e) {
        e.preventDefault();
        $.post("{{ route('rektor.ajax.amia.assignments.store') }}", $(this).serialize())
            .done(res => { $('#modal-assignment').modal('hide'); Toast.fire({ icon: 'success', title: res.message }); assignTable.ajax.reload(null, false); });
    });

    $(document).on('click', '.btn-del-assign', function() {
        $.ajax({
            url: "{{ route('rektor.ajax.amia.assignments.destroy', ':id') }}".replace(':id', $(this).data('id')), type: 'DELETE',
            success: r => { Toast.fire({ icon: 'success', title: r.message }); assignTable.ajax.reload(null, false); }
        });
    });

    // 3. TABEL PERIODE AUDIT & RTM
    let periodsTable = $('#periods_table').DataTable({
        autoWidth: false, processing: true,
        ajax: { url: "{{ route('rektor.ajax.amia.periods.index') }}", dataSrc: res => res.data || [] },
        columns: [
            { data: 'code', render: val => `<code>${val}</code>` },
            { data: 'name', render: val => `<span class="fw-semibold">${val}</span>` },
            { data: null, render: row => `${row.audit_start_date?.substring(0,10)} s.d. ${row.audit_end_date?.substring(0,10)}` },
            { data: 'rtm_date', render: val => val ? val.substring(0,10) : '<span class="text-muted">Belum dijadwalkan</span>' },
            { data: 'findings_count', className: 'text-center', render: val => `<span class="badge bg-primary-subtle text-primary">${val || 0} Temuan</span>` },
            {
                data: null, orderable: false, className: 'text-center',
                render: row => {
                    let json = encodeURIComponent(JSON.stringify(row));
                    return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><button type="button" class="dropdown-item btn-edit-period" data-json="${json}"><i class="ti ti-edit me-2"></i>Edit & Notulensi RTM</button></li>
                                <li><button type="button" class="dropdown-item text-danger btn-del-period" data-id="${row.id}"><i class="ti ti-trash me-2"></i>Hapus</button></li>
                            </ul>
                        </div>`;
                }
            }
        ]
    });

    $('#btn-add-period').click(function() {
        $('#form-period')[0].reset();
        $('#edit_period_id').val('');
        $('#modal-period').modal('show');
    });

    $(document).on('click', '.btn-edit-period', function() {
        let d = JSON.parse(decodeURIComponent($(this).data('json')));
        $('#edit_period_id').val(d.id);
        $('#period_renstra_id').val(d.renstra_period_id);
        $('#period_code').val(d.code);
        $('#period_name').val(d.name);
        $('#period_start').val(d.audit_start_date?.substring(0,10));
        $('#period_end').val(d.audit_end_date?.substring(0,10));
        $('#period_rtm_date').val(d.rtm_date?.substring(0,10) || '');
        $('#period_rtm_summary').val(d.rtm_minutes_summary || '');
        $('#modal-period').modal('show');
    });

    $('#form-period').submit(function(e) {
        e.preventDefault();
        let id = $('#edit_period_id').val();
        let url = id ? "{{ route('rektor.ajax.amia.periods.update', ':id') }}".replace(':id', id) : "{{ route('rektor.ajax.amia.periods.store') }}";
        $.ajax({
            url: url, type: id ? 'PUT' : 'POST', data: $(this).serialize(),
            success: res => { $('#modal-period').modal('hide'); Toast.fire({ icon: 'success', title: res.message }); periodsTable.ajax.reload(null, false); }
        });
    });

    $(document).on('click', '.btn-del-period', function() {
        $.ajax({
            url: "{{ route('rektor.ajax.amia.periods.destroy', ':id') }}".replace(':id', $(this).data('id')), type: 'DELETE',
            success: r => { Toast.fire({ icon: 'success', title: r.message }); periodsTable.ajax.reload(null, false); }
        });
    });
});
</script>
@endpush