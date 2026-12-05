@extends('layouts.app')

@section('title', 'Ketercapaian OBE & CPL Program Studi')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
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
                    <h4 class="fw-semibold mb-8">Outcome-Based Education (OBE): Ketercapaian CPL & CQI</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('rektor.dashboard') }}">Rektorat</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Ketercapaian OBE & CPL</li>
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
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h4 class="card-title mb-0 me-2">Daftar Capaian Pembelajaran Lulusan (CPL)</h4>
                    <select id="filter_prodi_id" class="form-select form-select-sm" style="width: 240px;">
                        <option value="">Semua Program Studi / Unit</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="btn-add-cpl" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-plus fs-4"></i> <span>Tambah Rumusan CPL</span>
                    </button>
                    <button type="button" id="btn-reload" class="btn btn-light-info text-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="w-100 overflow-hidden">
                <table id="cpl_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th>Program Studi</th>
                            <th>Kode & Domain</th>
                            <th>Rumusan CPL</th>
                            <th>Ambang Lulus</th>
                            <th>Rata-rata Capaian</th>
                            <th class="text-center" style="width: 70px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 1: TAMBAH / EDIT RUMUSAN CPL PRODI --}}
<div class="modal fade" id="modal-cpl" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-cpl">
            @csrf
            <input type="hidden" id="cpl_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-cpl-title">Tambah Rumusan CPL Program Studi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Program Studi <span class="text-danger">*</span></label>
                            <select class="form-select select2-cpl" name="unit_kerja_id" id="cpl_unit_id" style="width: 100%;" required>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Link IKU / Pilar Strategis</label>
                            <select class="form-select select2-cpl" name="strategic_pillar_id" id="cpl_pillar_id" style="width: 100%;">
                                <option value="">-- Pilih Pilar / IKU Terkait --</option>
                                @foreach($pillars as $pl)
                                    <option value="{{ $pl->id }}">{{ $pl->code }} - {{ $pl->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Versi Kurikulum <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="curriculum_version" id="cpl_curriculum" placeholder="Kurikulum OBE 2025" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Kode CPL <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="code" id="cpl_code" placeholder="CPL-01" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Domain CPL</label>
                            <select class="form-select" name="domain_category_id" id="cpl_domain_id">
                                <option value="">Pilih Domain...</option>
                                @foreach($obeDomains as $dom)
                                    <option value="{{ $dom->id }}">{{ $dom->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-semibold">Target Skor</label>
                            <input type="number" step="0.01" class="form-control" name="target_passing_score" id="cpl_target_score" value="70" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi / Rumusan CPL <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="description" id="cpl_description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan CPL</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL 2: RIWAYAT PENGUKURAN SKOR CPL & RENCANA CQI --}}
<div class="modal fade" id="modal-assessments" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pengukuran Ketercapaian & CQI: <span id="assess-cpl-title" class="text-primary fw-bold"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                {{-- Form Input Evaluasi Semester Baru --}}
                <form id="form-assessment" enctype="multipart/form-data" class="border rounded p-3 bg-light-subtle mb-4">
                    @csrf
                    <input type="hidden" name="obe_program_outcome_id" id="assess_cpl_id">
                    <h6 class="fw-bold text-primary mb-3"><i class="ti ti-chart-bar me-1"></i>Input Hasil Pengukuran Semester & Rencana CQI</h6>
                    <div class="row">
                        <div class="col-md-2 mb-2">
                            <label class="form-label fs-2 fw-semibold">Tahun Akademik *</label>
                            <input type="text" class="form-control form-control-sm" name="academic_year" placeholder="2025/2026" required>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label fs-2 fw-semibold">Semester *</label>
                            <select class="form-select form-select-sm" name="semester" required>
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label fs-2 fw-semibold">Angkatan</label>
                            <input type="text" class="form-control form-control-sm" name="cohort_year" placeholder="2023">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label fs-2 fw-semibold">Skor Capaian *</label>
                            <input type="number" step="0.01" class="form-control form-control-sm" name="achieved_score" placeholder="0 - 100" required>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label fs-2 fw-semibold">% Mhs Lulus CPL</label>
                            <input type="number" step="0.01" class="form-control form-control-sm" name="passing_student_percentage" placeholder="0 - 100">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label fs-2 fw-semibold">Portofolio (PDF/XLS)</label>
                            <input type="file" class="form-control form-control-sm" name="evidence_file">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6 mb-2">
                            <label class="form-label fs-2 fw-semibold">Analisis Ketercapaian CPL</label>
                            <textarea class="form-control form-control-sm" name="evaluation_analysis" rows="2" placeholder="Evaluasi faktor pendukung/penghambat capaian..."></textarea>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label fs-2 fw-semibold">Rencana Tindak Lanjut (CQI Semester Depan)</label>
                            <textarea class="form-control form-control-sm" name="cqi_action_plan" rows="2" placeholder="Perbaikan RPS, metode asesmen, atau praktikum..."></textarea>
                        </div>
                    </div>
                    <div class="text-end mt-2">
                        <button type="submit" class="btn btn-sm btn-primary">Simpan Evaluasi & CQI</button>
                    </div>
                </form>

                {{-- Tabel Riwayat Pengukuran --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-sm w-100" id="table-assessments-list">
                        <thead class="table-light">
                            <tr>
                                <th>Periode & Angkatan</th>
                                <th>Skor Capaian</th>
                                <th>% Mhs Lulus</th>
                                <th>Analisis & Rencana CQI</th>
                                <th>Portofolio</th>
                                <th class="text-center" style="width: 60px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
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

    $('.select2-cpl').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-cpl'), width: '100%' });

    let table = $('#cpl_table').DataTable({
        autoWidth: false, processing: true,
        ajax: {
            url: "{{ route('rektor.ajax.obe.outcomes.index') }}",
            data: function(d) { d.unit_kerja_id = $('#filter_prodi_id').val(); },
            dataSrc: res => res.data || []
        },
        columns: [
            {
                data: null,
                render: row => `<span class="fw-semibold d-block">${row.unit_kerja?.nama_unit || '-'}</span><small class="text-muted">${row.curriculum_version}</small>`
            },
            {
                data: null,
                render: row => `<code>${row.code}</code><br>${row.domain_category ? `<span class="badge bg-info-subtle text-info mt-1">${row.domain_category.name}</span>` : ''}`
            },
            { data: 'description' },
            { data: 'target_passing_score', render: val => `<strong>${Number(val).toFixed(1)}</strong>` },
            {
                data: null,
                render: row => {
                    let avg = parseFloat(row.assessments_avg_achieved_score);
                    if (isNaN(avg)) return '<span class="text-muted fs-2">Belum diukur</span>';
                    let badge = avg >= parseFloat(row.target_passing_score) ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
                    return `<span class="badge ${badge} fw-bold fs-3">${avg.toFixed(2)}</span>`;
                }
            },
            {
                data: null, orderable: false, className: 'text-center',
                render: row => {
                    let json = encodeURIComponent(JSON.stringify(row));
                    return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><button type="button" class="dropdown-item text-primary btn-assessments" data-id="${row.id}" data-title="${row.code} (${row.unit_kerja?.nama_unit})"><i class="ti ti-chart-bar me-2"></i>Pengukuran & CQI</button></li>
                                <li><button type="button" class="dropdown-item btn-edit-cpl" data-json="${json}"><i class="ti ti-edit me-2"></i>Edit CPL</button></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><button type="button" class="dropdown-item text-danger btn-del-cpl" data-id="${row.id}"><i class="ti ti-trash me-2"></i>Hapus</button></li>
                            </ul>
                        </div>`;
                }
            }
        ]
    });

    $('#filter_prodi_id').change(() => table.ajax.reload());
    $('#btn-reload').click(() => table.ajax.reload(null, false));

    $('#btn-add-cpl').click(function() {
        $('#form-cpl')[0].reset();
        $('#cpl_id').val('');
        $('#modal-cpl-title').text('Tambah Rumusan CPL Program Studi');
        $('#modal-cpl').modal('show');
    });

    $(document).on('click', '.btn-edit-cpl', function() {
        let d = JSON.parse(decodeURIComponent($(this).data('json')));
        $('#cpl_id').val(d.id);
        $('#modal-cpl-title').text('Edit CPL: ' + d.code);
        $('#cpl_unit_id').val(d.unit_kerja_id).trigger('change');
        $('#cpl_pillar_id').val(d.strategic_pillar_id || '').trigger('change');
        $('#cpl_curriculum').val(d.curriculum_version);
        $('#cpl_code').val(d.code);
        $('#cpl_domain_id').val(d.domain_category_id || '');
        $('#cpl_target_score').val(d.target_passing_score);
        $('#cpl_description').val(d.description);
        $('#modal-cpl').modal('show');
    });

    $('#form-cpl').submit(function(e) {
        e.preventDefault();
        let id = $('#cpl_id').val();
        let url = id ? "{{ route('rektor.ajax.obe.outcomes.update', ':id') }}".replace(':id', id) : "{{ route('rektor.ajax.obe.outcomes.store') }}";
        $.ajax({
            url: url, type: id ? 'PUT' : 'POST', data: $(this).serialize(),
            success: res => { $('#modal-cpl').modal('hide'); Toast.fire({ icon: 'success', title: res.message }); table.ajax.reload(null, false); }
        });
    });

    $(document).on('click', '.btn-del-cpl', function() {
        $.ajax({
            url: "{{ route('rektor.ajax.obe.outcomes.destroy', ':id') }}".replace(':id', $(this).data('id')), type: 'DELETE',
            success: r => { Toast.fire({ icon: 'success', title: r.message }); table.ajax.reload(null, false); }
        });
    });

    // --- KELOLA PENGUKURAN & CQI ---
    function loadAssessments(cplId) {
        $('#table-assessments-list tbody').html('<tr><td colspan="6" class="text-center text-muted">Memuat riwayat pengukuran...</td></tr>');
        $.get("{{ route('rektor.ajax.obe.assessments.index') }}", { obe_program_outcome_id: cplId }, function(res) {
            let list = res.data || [];
            let html = '';
            if (list.length) {
                list.forEach(a => {
                    let fileLink = a.evidence_file_path
                        ? `<a href="/storage/${a.evidence_file_path}" target="_blank" class="btn btn-xs btn-outline-info"><i class="ti ti-download"></i> File</a>`
                        : '-';
                    html += `<tr>
                        <td><strong>${a.academic_year} (${a.semester})</strong><br><small class="text-muted">Angkatan: ${a.cohort_year || '-'}</small></td>
                        <td class="fw-bold text-primary">${Number(a.achieved_score).toFixed(2)}</td>
                        <td>${Number(a.passing_student_percentage || 0).toFixed(1)}%</td>
                        <td><div class="fs-2"><strong>Evaluasi:</strong> ${a.evaluation_analysis || '-'}</div><div class="fs-2 text-success mt-1"><strong>CQI:</strong> ${a.cqi_action_plan || '-'}</div></td>
                        <td class="text-center">${fileLink}</td>
                        <td class="text-center"><button type="button" class="btn btn-sm btn-light-danger text-danger btn-del-assess" data-id="${a.id}"><i class="ti ti-trash"></i></button></td>
                    </tr>`;
                });
            } else {
                html = '<tr><td colspan="6" class="text-center text-muted">Belum ada data pengukuran CPL.</td></tr>';
            }
            $('#table-assessments-list tbody').html(html);
        });
    }

    $(document).on('click', '.btn-assessments', function() {
        let cplId = $(this).data('id');
        $('#assess_cpl_id').val(cplId);
        $('#assess-cpl-title').text($(this).data('title'));
        loadAssessments(cplId);
        $('#modal-assessments').modal('show');
    });

    $('#form-assessment').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        let cplId = $('#assess_cpl_id').val();
        $.ajax({
            url: "{{ route('rektor.ajax.obe.assessments.store') }}", type: 'POST',
            data: formData, processData: false, contentType: false,
            success: res => {
                $('#form-assessment')[0].reset();
                $('#assess_cpl_id').val(cplId);
                Toast.fire({ icon: 'success', title: res.message });
                loadAssessments(cplId);
                table.ajax.reload(null, false);
            }
        });
    });

    $(document).on('click', '.btn-del-assess', function() {
        let cplId = $('#assess_cpl_id').val();
        $.ajax({
            url: "{{ route('rektor.ajax.obe.assessments.destroy', ':id') }}".replace(':id', $(this).data('id')), type: 'DELETE',
            success: r => { Toast.fire({ icon: 'success', title: r.message }); loadAssessments(cplId); table.ajax.reload(null, false); }
        });
    });
});
</script>
@endpush