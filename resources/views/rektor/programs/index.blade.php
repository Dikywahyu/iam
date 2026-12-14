@extends('layouts.app')

@section('title', 'Daftar Program Kerja Rektor')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" />
<style>
    table.dataTable.dtr-column > tbody > tr > td.dtr-control:before {
        top: 50% !important; left: 50% !important; transform: translate(-50%, -50%) !important;
        height: 18px !important; width: 18px !important; line-height: 16px !important;
        border-radius: 50% !important; background-color: #5d87ff !important; color: #fff !important;
        content: '+' !important; font-family: monospace !important; font-weight: bold !important;
        position: absolute !important; text-align: center !important;
    }
    table.dataTable.dtr-column > tbody > tr.parent > td.dtr-control:before { background-color: #fa896b !important; content: '-' !important; }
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
                    <h4 class="fw-semibold mb-8">Program Kerja Rektor</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('rektor.dashboard') }}">Rektorat</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Program Kerja</li>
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
                <div class="d-flex align-items-center gap-2">
                    <h4 class="card-title mb-0">Daftar Program Kerja</h4>
                    <button type="button" class="btn btn-outline-primary btn-sm ms-2" data-bs-toggle="collapse" data-bs-target="#filter-panel">
                        <i class="ti ti-filter fs-4"></i> Filter
                    </button>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="btn-add" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-plus fs-4"></i> <span>Tambah Program Kerja</span>
                    </button>
                    <button type="button" id="btn-reload" class="btn btn-light-info text-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            {{-- Panel Filter --}}
            <div class="collapse mb-4" id="filter-panel">
                <div class="card card-body bg-light-subtle border shadow-none p-3 mb-0">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fs-2 fw-semibold">Periode Renstra</label>
                            <select class="form-select form-select-sm filter-input" id="filter_renstra">
                                <option value="">Semua Periode</option>
                                @foreach($periods as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fs-2 fw-semibold">Koordinator Utama</label>
                            <select class="form-select form-select-sm filter-input" id="filter_lead_unit">
                                <option value="">Semua Koordinator</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-100 overflow-hidden">
                <table id="programs_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th style="width: 25px;"></th>
                            <th>Kode</th>
                            <th>Nama Program Kerja</th>
                            <th>Pilar / IKU Terkait</th>
                            <th>Koordinator Utama</th>
                            <th>Prioritas</th>
                            <th class="text-center">Unit Pelaksana</th>
                            <th class="text-center" style="width: 70px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah / Edit Program Kerja --}}
<div class="modal fade" id="modal-program" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-program">
            @csrf
            <input type="hidden" id="program_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">Tambah Program Kerja Rektor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Periode Renstra <span class="text-danger">*</span></label>
                            <select class="form-select" name="renstra_period_id" id="input_renstra_period_id" required>
                                @foreach($periods as $p)
                                    <option value="{{ $p->id }}" {{ $p->is_active ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Pilar / IKU Terkait <span class="text-danger">*</span></label>
                            <select class="form-select select2" name="strategic_pillar_id" id="input_strategic_pillar_id" style="width: 100%;" required></select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Kode Program <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="code" id="input_code" placeholder="PRG-01" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Koordinator Utama</label>
                            <select class="form-select select2" name="lead_unit_kerja_id" id="input_lead_unit_kerja_id" style="width: 100%;">
                                <option value="">Pilih Unit...</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Prioritas</label>
                            <select class="form-select" name="priority_id" id="input_priority_id">
                                <option value="">Pilih Prioritas...</option>
                                @foreach($priorities as $pr)
                                    <option value="{{ $pr->id }}">{{ $pr->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Program Kerja <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" id="input_title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi & Ruang Lingkup</label>
                        <textarea class="form-control" name="description" id="input_description" rows="2"></textarea>
                    </div>

                    {{-- Atribut Dinamis (Custom Fields JSON) --}}
                    <div class="border rounded p-3 bg-light-subtle">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-semibold mb-0 text-primary"><i class="ti ti-adjustments me-1"></i>Atribut Tambahan Dinamis (Opsional)</label>
                            <button type="button" class="btn btn-xs btn-outline-primary" id="btn-add-custom-field">
                                <i class="ti ti-plus"></i> Tambah Atribut
                            </button>
                        </div>
                        <div id="custom-fields-container"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-save">Simpan Program</button>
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

    $('#input_strategic_pillar_id, #input_lead_unit_kerja_id').select2({
        theme: 'bootstrap-5', dropdownParent: $('#modal-program'), width: '100%'
    });

    function loadPillarsOptions(renstraId, selectedPillarId = '') {
        $.get("{{ route('rektor.ajax.pillars.index') }}", { renstra_period_id: renstraId }, function(res) {
            let sel = $('#input_strategic_pillar_id');
            sel.empty().append('<option value="">Pilih Pilar / IKU...</option>');
            (res.data || []).forEach(p => {
                sel.append(new Option(`${p.code} - ${p.title}`, p.id, false, String(p.id) === String(selectedPillarId)));
            });
            if (selectedPillarId) {
                sel.val(String(selectedPillarId));
            }
            sel.trigger('change');
        });
    }

    function addCustomFieldRow(key = '', value = '') {
        $('#custom-fields-container').append(`
            <div class="row g-2 mb-2 custom-field-row">
                <div class="col-5"><input type="text" class="form-control form-control-sm cf-key" placeholder="Nama Field (misal: Mitra)" value="${key}"></div>
                <div class="col-6"><input type="text" class="form-control form-control-sm cf-val" placeholder="Nilai" value="${value}"></div>
                <div class="col-1"><button type="button" class="btn btn-sm btn-light-danger text-danger btn-remove-cf"><i class="ti ti-x"></i></button></div>
            </div>`);
    }

    $('#btn-add-custom-field').click(() => addCustomFieldRow());
    $(document).on('click', '.btn-remove-cf', function() { $(this).closest('.custom-field-row').remove(); });

    let table = $('#programs_table').DataTable({
        autoWidth: false,
        processing: true,
        responsive: { details: { type: 'column', target: 0 } },
        ajax: {
            url: "{{ route('rektor.ajax.programs.index') }}",
            data: function(d) {
                d.renstra_period_id = $('#filter_renstra').val();
                d.lead_unit_kerja_id = $('#filter_lead_unit').val();
            },
            dataSrc: res => res.data || []
        },
        columns: [
            { data: null, defaultContent: '', className: 'dtr-control', orderable: false },
            { data: 'code', render: val => `<code>${val}</code>` },
            {
                data: null,
                render: row => `<h6 class="fs-3 fw-semibold mb-0">${row.title}</h6><small class="text-muted">${row.description || ''}</small>`
            },
            { data: null, render: row => row.strategic_pillar ? `<span class="badge bg-info-subtle text-info">${row.strategic_pillar.code}</span> ${row.strategic_pillar.title}` : '-' },
            { data: null, render: row => row.lead_unit_kerja?.nama_unit || '-' },
            {
                data: null,
                render: row => row.priority ? `<span class="badge text-white" style="background-color:${row.priority.color_hex || '#5d87ff'}">${row.priority.name}</span>` : '-'
            },
            {
                data: 'unit_targets_count', className: 'text-center',
                render: (val, type, row) => {
                    let targetUrl = "{{ route('rektor.view.targets', ':hashid') }}".replace(':hashid', row.hashid || row.id);
                    return `<a href="${targetUrl}" class="btn btn-sm btn-outline-primary rounded-pill px-3"><i class="ti ti-hierarchy me-1"></i>${val || 0} Unit</a>`;
                }
            },
            {
                data: null, orderable: false, className: 'text-center',
                render: row => {
                    let json = encodeURIComponent(JSON.stringify(row));
                    let targetUrl = "{{ route('rektor.view.targets', ':hashid') }}".replace(':hashid', row.hashid || row.id);
                    return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="${targetUrl}" class="dropdown-item text-primary"><i class="ti ti-hierarchy me-2"></i>Cascading Target Unit</a></li>
                                <li><button type="button" class="dropdown-item btn-edit" data-json="${json}"><i class="ti ti-edit me-2"></i>Edit Program</button></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><button type="button" class="dropdown-item text-danger btn-delete" data-id="${row.id}"><i class="ti ti-trash me-2"></i>Hapus</button></li>
                            </ul>
                        </div>`;
                }
            }
        ],
        language: { search: "", searchPlaceholder: "Cari program kerja..." }
    });

    $('.filter-input').change(() => table.ajax.reload());
    $('#btn-reload').click(() => table.ajax.reload(null, false));
    $('#input_renstra_period_id').change(function() { loadPillarsOptions($(this).val()); });

    $('#btn-add').click(function() {
        $('#form-program')[0].reset();
        $('#program_id').val('');
        $('#custom-fields-container').empty();
        $('#modal-title').text('Tambah Program Kerja Rektor');
        loadPillarsOptions($('#input_renstra_period_id').val());
        $('#modal-program').modal('show');
    });

    $(document).on('click', '.btn-edit', function() {
        let data = JSON.parse(decodeURIComponent($(this).data('json')));
        $('#program_id').val(data.id);
        $('#modal-title').text('Edit Program: ' + data.code);
        $('#input_renstra_period_id').val(data.renstra_period_id);
        $('#input_code').val(data.code);
        $('#input_lead_unit_kerja_id').val(data.lead_unit_kerja_id || '').trigger('change');
        $('#input_priority_id').val(data.priority_id || '');
        $('#input_title').val(data.title);
        $('#input_description').val(data.description || '');

        $('#custom-fields-container').empty();
        if (data.custom_fields) {
            Object.entries(data.custom_fields).forEach(([k, v]) => addCustomFieldRow(k, v));
        }

        if (data.strategic_pillar_id && data.strategic_pillar) {
            let sel = $('#input_strategic_pillar_id');
            sel.empty().append(new Option(`${data.strategic_pillar.code} - ${data.strategic_pillar.title}`, data.strategic_pillar_id, true, true)).trigger('change');
        }
        loadPillarsOptions(data.renstra_period_id, data.strategic_pillar_id);
        $('#modal-program').modal('show');
    });

    $('#form-program').submit(function(e) {
        e.preventDefault();
        let id = $('#program_id').val();
        let url = id ? "{{ route('rektor.ajax.programs.update', ':id') }}".replace(':id', id) : "{{ route('rektor.ajax.programs.store') }}";
        let method = id ? 'PUT' : 'POST';

        let customFields = {};
        $('.custom-field-row').each(function() {
            let k = $(this).find('.cf-key').val().trim();
            let v = $(this).find('.cf-val').val().trim();
            if (k) customFields[k] = v;
        });

        $.ajax({
            url: url, type: 'POST',
            data: {
                _method: method,
                renstra_period_id: $('#input_renstra_period_id').val(),
                strategic_pillar_id: $('#input_strategic_pillar_id').val(),
                lead_unit_kerja_id: $('#input_lead_unit_kerja_id').val() || null,
                priority_id: $('#input_priority_id').val() || null,
                code: $('#input_code').val(),
                title: $('#input_title').val(),
                description: $('#input_description').val(),
                custom_fields: Object.keys(customFields).length ? customFields : null
            },
            success: res => {
                $('#modal-program').modal('hide');
                Toast.fire({ icon: 'success', title: res.message });
                table.ajax.reload(null, false);
            },
            error: xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Periksa inputan Anda', 'error')
        });
    });

    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Program Kerja?', text: 'Program dan target turunannya akan diarsipkan.', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
        }).then(res => {
            if (res.isConfirmed) {
                $.ajax({
                    url: "{{ route('rektor.ajax.programs.destroy', ':id') }}".replace(':id', id), type: 'DELETE',
                    success: r => { Toast.fire({ icon: 'success', title: r.message }); table.ajax.reload(null, false); }
                });
            }
        });
    });
});
</script>
@endpush