@extends('layouts.app')

@section('title', 'Cascading Target Unit Kerja')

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
    {{-- Header Informasi Program Induk --}}
    <div class="card bg-primary-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <span class="badge bg-primary text-white mb-2">{{ $program->code }} &bull; {{ $program->renstraPeriod->name ?? '' }}</span>
                    <h4 class="fw-bold mb-1">{{ $program->title }}</h4>
                    <p class="text-muted mb-0 fs-3">Pilar/IKU: <strong>{{ $program->strategicPillar->code ?? '' }} - {{ $program->strategicPillar->title ?? '' }}</strong></p>
                </div>
                <a href="{{ route('rektor.view.programs') }}" class="btn btn-outline-primary bg-white">
                    <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Program
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h4 class="card-title mb-0">Distribusi Target per Fakultas / Prodi / Biro</h4>
                <div class="d-flex gap-2">
                    <button type="button" id="btn-add-target" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-plus fs-4"></i> <span>Tetapkan Target Unit</span>
                    </button>
                </div>
            </div>

            <div class="w-100 overflow-hidden">
                <table id="targets_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th>Unit Pelaksana</th>
                            <th>Tahun</th>
                            <th>Breakdown Triwulan (Q1-Q4)</th>
                            <th>Target Tahunan</th>
                            <th>Pagu RKAT</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 70px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah / Edit Target Unit --}}
<div class="modal fade" id="modal-target" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-target">
            @csrf
            <input type="hidden" id="target_id">
            <input type="hidden" name="rector_program_id" value="{{ $program->id }}">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-target-title">Tetapkan Target Unit Kerja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Unit Kerja Pelaksana <span class="text-danger">*</span></label>
                            <select class="form-select select2" name="unit_kerja_id" id="input_unit_kerja_id" style="width: 100%;" required>
                                <option value="">Pilih Unit Kerja...</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Tahun Anggaran <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="fiscal_year" id="input_fiscal_year" value="{{ date('Y') }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Satuan Target <span class="text-danger">*</span></label>
                            <select class="form-select" name="measurement_unit_id" id="input_measurement_unit_id" required>
                                @foreach($measurementUnits as $mu)
                                    <option value="{{ $mu->id }}">{{ $mu->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row bg-light-subtle p-2 rounded border mx-0 mb-3">
                        <div class="col-12 mb-2"><span class="fw-semibold fs-2 text-primary">Breakdown Target per Triwulan</span></div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label fs-2">Triwulan 1 (Q1)</label>
                            <input type="number" step="0.01" class="form-control q-input" name="target_q1" id="input_q1" value="0">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label fs-2">Triwulan 2 (Q2)</label>
                            <input type="number" step="0.01" class="form-control q-input" name="target_q2" id="input_q2" value="0">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label fs-2">Triwulan 3 (Q3)</label>
                            <input type="number" step="0.01" class="form-control q-input" name="target_q3" id="input_q3" value="0">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label fs-2">Triwulan 4 (Q4)</label>
                            <input type="number" step="0.01" class="form-control q-input" name="target_q4" id="input_q4" value="0">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Total Target Tahunan <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control fw-bold" name="target_annual" id="input_target_annual" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Pagu Anggaran RKAT (Rp)</label>
                            <input type="number" step="1" class="form-control" name="budget_allocated" id="input_budget_allocated" value="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Status Traffic Light</label>
                            <select class="form-select" name="status_id" id="input_status_id">
                                <option value="">Pilih Status...</option>
                                @foreach($statuses as $st)
                                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Target</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal Rencana Aksi (Action Plan) Unit --}}
<div class="modal fade" id="modal-action-plans" data-bs-focus="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rencana Aksi Operasional: <span id="ap-unit-title" class="text-primary fw-bold"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="active_target_id_for_ap">
                <div class="text-end mb-3">
                    <button type="button" class="btn btn-sm btn-primary" id="btn-add-ap">
                        <i class="ti ti-plus"></i> Tambah Rencana Aksi
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm w-100" id="table-ap-list">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Sub-Kegiatan / Rencana Aksi</th>
                                <th>Jadwal Pelaksanaan</th>
                                <th>Kebutuhan Anggaran</th>
                                <th>Progres (%)</th>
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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });

    $('#input_unit_kerja_id').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-target'), width: '100%' });

    // Matikan focus trap Bootstrap pada modal action plan agar input SweetAlert2 bisa diklik
    const modalApEl = document.getElementById('modal-action-plans');
    if (modalApEl) {
        modalApEl.addEventListener('shown.bs.modal', function () {
            const inst = bootstrap.Modal.getInstance(modalApEl);
            if (inst && inst._focustrap) inst._focustrap.deactivate();
        });
    }

    let table = $('#targets_table').DataTable({
        autoWidth: false,
        processing: true,
        ajax: {
            url: "{{ route('rektor.ajax.targets.index') }}",
            data: { rector_program_id: "{{ $program->id }}" },
            dataSrc: res => res.data || []
        },
        columns: [
            { data: null, render: row => `<span class="fw-semibold">${row.unit_kerja?.nama_unit || '-'}</span>` },
            { data: 'fiscal_year' },
            { data: null, render: row => `<small>Q1: ${row.target_q1} | Q2: ${row.target_q2} | Q3: ${row.target_q3} | Q4: ${row.target_q4}</small>` },
            { data: null, render: row => `<strong>${Number(row.target_annual).toLocaleString('id-ID')}</strong> ${row.measurement_unit?.name || ''}` },
            { data: 'budget_allocated', render: val => 'Rp ' + Number(val || 0).toLocaleString('id-ID') },
            {
                data: null,
                render: row => row.status
                    ? `<span class="badge text-white" style="background-color:${row.status.color_hex || '#64748b'}">${row.status.name}</span>`
                    : '<span class="badge bg-secondary-subtle text-secondary">Belum Dinilai</span>'
            },
            {
                data: null, orderable: false, className: 'text-center',
                render: row => {
                    let json = encodeURIComponent(JSON.stringify(row));
                    return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><button type="button" class="dropdown-item text-info btn-action-plans" data-id="${row.id}" data-unit="${row.unit_kerja?.nama_unit}"><i class="ti ti-list-check me-2"></i>Rencana Aksi</button></li>
                                <li><button type="button" class="dropdown-item btn-edit" data-json="${json}"><i class="ti ti-edit me-2"></i>Edit Target</button></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><button type="button" class="dropdown-item text-danger btn-delete" data-id="${row.id}"><i class="ti ti-trash me-2"></i>Hapus</button></li>
                            </ul>
                        </div>`;
                }
            }
        ]
    });

    $('#btn-add-target').click(function() {
        $('#form-target')[0].reset();
        $('#target_id').val('');
        $('#input_unit_kerja_id').prop('disabled', false).val('').trigger('change');
        $('#modal-target-title').text('Tetapkan Target Unit Kerja');
        $('#modal-target').modal('show');
    });

    $(document).on('click', '.btn-edit', function() {
        let data = JSON.parse(decodeURIComponent($(this).data('json')));
        $('#target_id').val(data.id);
        $('#modal-target-title').text('Edit Target: ' + (data.unit_kerja?.nama_unit || ''));
        $('#input_unit_kerja_id').val(data.unit_kerja_id).trigger('change').prop('disabled', true);
        $('#input_fiscal_year').val(data.fiscal_year);
        $('#input_measurement_unit_id').val(data.measurement_unit_id);
        $('#input_q1').val(data.target_q1);
        $('#input_q2').val(data.target_q2);
        $('#input_q3').val(data.target_q3);
        $('#input_q4').val(data.target_q4);
        $('#input_target_annual').val(data.target_annual);
        $('#input_budget_allocated').val(data.budget_allocated);
        $('#input_status_id').val(data.status_id || '');
        $('#modal-target').modal('show');
    });

    $('#form-target').submit(function(e) {
        e.preventDefault();
        let id = $('#target_id').val();
        let url = id
            ? "{{ route('rektor.ajax.targets.update', ':id') }}".replace(':id', id)
            : "{{ route('rektor.ajax.targets.store') }}";

        $('#input_unit_kerja_id').prop('disabled', false);

        // Gunakan POST + _method=PUT agar seluruh field terbaca sempurna oleh Laravel
        let formData = $(this).serialize() + (id ? '&_method=PUT' : '');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: res => {
                $('#modal-target').modal('hide');
                Toast.fire({ icon: 'success', title: res.message });
                table.ajax.reload(null, false);
            },
            error: xhr => {
                let msg = xhr.responseJSON?.message || 'Periksa kembali inputan';
                if (xhr.responseJSON?.errors) {
                    msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                Swal.fire({ title: 'Gagal', html: msg, icon: 'error' });
            }
        });
    });

    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Target Unit?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
        }).then(res => {
            if (res.isConfirmed) {
                $.ajax({
                    url: "{{ route('rektor.ajax.targets.destroy', ':id') }}".replace(':id', id), type: 'DELETE',
                    success: r => { Toast.fire({ icon: 'success', title: r.message }); table.ajax.reload(null, false); }
                });
            }
        });
    });

    // --- KELOLA RENCANA AKSI (ACTION PLAN) ---
    function loadActionPlans(targetId) {
        let url = "{{ route('rektor.ajax.targets.show', ':id') }}".replace(':id', targetId);
        $('#table-ap-list tbody').html('<tr><td colspan="5" class="text-center text-muted">Memuat rencana aksi...</td></tr>');
        $.get(url, function(res) {
            let plans = res.data?.action_plans || [];
            let html = '';
            if (plans.length) {
                plans.forEach(p => {
                    html += `<tr>
                        <td class="fw-semibold">${p.activity_name}</td>
                        <td>${p.start_date || '-'} s.d. ${p.end_date || '-'}</td>
                        <td>Rp ${Number(p.budget_needed || 0).toLocaleString('id-ID')}</td>
                        <td>${p.completion_percentage || 0}%</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-light-danger text-danger btn-del-ap" data-id="${p.id}"><i class="ti ti-trash"></i></button>
                        </td>
                    </tr>`;
                });
            } else {
                html = '<tr><td colspan="5" class="text-center text-muted">Belum ada rencana aksi operasional.</td></tr>';
            }
            $('#table-ap-list tbody').html(html);
        });
    }

    $(document).on('click', '.btn-action-plans', function() {
        let targetId = $(this).data('id');
        $('#active_target_id_for_ap').val(targetId);
        $('#ap-unit-title').text($(this).data('unit'));
        loadActionPlans(targetId);
        $('#modal-action-plans').modal('show');
    });

    $('#btn-add-ap').click(function() {
        let targetId = $('#active_target_id_for_ap').val();
        Swal.fire({
            target: document.getElementById('modal-action-plans'),
            title: 'Tambah Rencana Aksi',
            html: `
                <div class="text-start">
                    <div class="mb-2"><label class="form-label fs-2 fw-semibold">Nama Kegiatan *</label><input id="sw-ap-name" class="form-control"></div>
                    <div class="row">
                        <div class="col-6 mb-2"><label class="form-label fs-2 fw-semibold">Tanggal Mulai</label><input type="date" id="sw-ap-start" class="form-control"></div>
                        <div class="col-6 mb-2"><label class="form-label fs-2 fw-semibold">Tanggal Selesai</label><input type="date" id="sw-ap-end" class="form-control"></div>
                    </div>
                    <div class="mb-2"><label class="form-label fs-2 fw-semibold">Kebutuhan Anggaran (Rp)</label><input type="number" id="sw-ap-budget" class="form-control" value="0"></div>
                </div>`,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            preConfirm: () => {
                let name = document.getElementById('sw-ap-name').value.trim();
                if (!name) { Swal.showValidationMessage('Nama kegiatan wajib diisi'); return false; }
                return {
                    program_unit_target_id: targetId,
                    activity_name: name,
                    start_date: document.getElementById('sw-ap-start').value,
                    end_date: document.getElementById('sw-ap-end').value,
                    budget_needed: document.getElementById('sw-ap-budget').value || 0
                };
            }
        }).then(res => {
            if (res.isConfirmed) {
                $.post("{{ route('rektor.ajax.action-plans.store') }}", res.value).done(r => {
                    Toast.fire({ icon: 'success', title: r.message });
                    loadActionPlans(targetId);
                });
            }
        });
    });

    $(document).on('click', '.btn-del-ap', function() {
        let id = $(this).data('id');
        let targetId = $('#active_target_id_for_ap').val();
        $.ajax({
            url: "{{ route('rektor.ajax.action-plans.destroy', ':id') }}".replace(':id', id), type: 'DELETE',
            success: r => { Toast.fire({ icon: 'success', title: r.message }); loadActionPlans(targetId); }
        });
    });
});
</script>
@endpush