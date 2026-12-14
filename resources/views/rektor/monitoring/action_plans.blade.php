@extends('layouts.app')

@section('title', 'Rencana Kerja Unit & Delegasi Pelaksana')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<style>
    .swal2-container { z-index: 2050 !important; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    {{-- Header --}}
    <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden">
        <div class="card-body p-4" style="background: linear-gradient(120deg, rgba(79,70,229,0.10) 0%, rgba(14,165,233,0.08) 100%);">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h4 class="fw-bold mb-1 text-dark">Rencana Kerja Unit &amp; Delegasi Pelaksana</h4>
                    <p class="text-muted mb-0">PIC Unit dapat menyusun rencana aksi dari Target Unit, mendelegasikan pelaksana (anggota unit maupun lintas unit), dan memantau log realisasinya.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('rektor.view.kanban') }}" class="btn btn-light border rounded-pill px-3 fw-semibold">
                        <i class="ti ti-layout-kanban me-1"></i> Kanban Realisasi
                    </a>
                    <button type="button" id="btn-add-plan" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="ti ti-plus me-1"></i> Tambah Rencana Kerja
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4 rounded-4">
        <div class="card-body p-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-semibold small">Filter Target Unit / Program Kerja</label>
                    <select id="filter_target_id" class="form-select select2-basic">
                        <option value="">-- Semua Target Unit --</option>
                        @foreach($targets as $t)
                            <option value="{{ $t->id }}">
                                [{{ $t->fiscal_year }}] {{ $t->unitKerja?->nama_unit ?? '-' }} — {{ $t->rectorProgram?->title ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Filter Status</label>
                    <select id="filter_status_id" class="form-select">
                        <option value="">-- Semua Status --</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->id }}">{{ $st->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="button" id="btn-reload-plans" class="btn btn-light border rounded-pill px-3">
                        <i class="ti ti-rotate me-1"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Rencana Kerja + Log Realisasi --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="action_plans_table" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Target Unit &amp; Program</th>
                            <th>Rencana Kerja</th>
                            <th>Pelaksana (Delegasi)</th>
                            <th>Jadwal</th>
                            <th>Log Realisasi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah / Edit Rencana Kerja --}}
<div class="modal fade" id="modal-plan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="form-plan">
            @csrf
            <input type="hidden" id="plan_id">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modal-plan-title">Tambah Rencana Kerja Unit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Target Unit &amp; Program Kerja <span class="text-danger">*</span></label>
                        <select id="input_target_id" name="program_unit_target_id" class="form-select select2-modal" required>
                            <option value="">Pilih Target Unit...</option>
                            @foreach($targets as $t)
                                <option value="{{ $t->id }}">
                                    [{{ $t->fiscal_year }}] {{ $t->unitKerja?->nama_unit ?? '-' }} — {{ $t->rectorProgram?->title ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Judul Rencana Kerja <span class="text-danger">*</span></label>
                        <input type="text" id="input_activity_name" name="activity_name" class="form-control" placeholder="Contoh: Penyusunan Modul Praktikum & Workshop Dosen" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Delegasikan Pelaksana (Dalam / Luar Unit)</label>
                            <select id="input_pic_user_id" name="pic_user_id" class="form-select select2-modal">
                                <option value="">-- Pilih Pelaksana --</option>
                                @foreach($users as $u)
                                    @php
                                        $uUnit = $u->karyawan?->unitKerja?->nama_unit ?? ($u->karyawan?->unit_kerja ?? 'Lintas Unit');
                                    @endphp
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $uUnit }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Status Progres</label>
                            <select id="input_status_id" name="status_id" class="form-select">
                                <option value="">-- Pilih Status --</option>
                                @foreach($statuses as $st)
                                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Tanggal Mulai</label>
                            <input type="date" id="input_start_date" name="start_date" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Target Selesai</label>
                            <input type="date" id="input_end_date" name="end_date" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Kebutuhan Anggaran (Rp)</label>
                            <input type="number" id="input_budget_needed" name="budget_needed" class="form-control" min="0" value="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold" id="btn-save-plan">Simpan Rencana Kerja</button>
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

    $('.select2-basic').select2({ theme: 'bootstrap-5', width: '100%' });
    $('.select2-modal').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-plan'), width: '100%' });

    let table = $('#action_plans_table').DataTable({
        processing: true,
        ajax: {
            url: "{{ route('rektor.ajax.action-plans.index') }}",
            data: function(d) {
                d.program_unit_target_id = $('#filter_target_id').val();
                d.status_id = $('#filter_status_id').val();
            },
            dataSrc: res => res.data || []
        },
        columns: [
            {
                data: null,
                render: row => {
                    let unitName = row.program_unit_target?.unit_kerja?.nama_unit || '-';
                    let progName = row.program_unit_target?.rector_program?.title || '-';
                    return `<div class="fw-semibold text-dark">${progName}</div><small class="text-primary">${unitName}</small>`;
                }
            },
            {
                data: null,
                render: row => `<div class="fw-bold text-dark">${row.activity_name || '-'}</div>`
            },
            {
                data: null,
                render: row => row.pic_user
                    ? `<span class="badge bg-primary-subtle text-primary fw-semibold">${row.pic_user.name}</span>`
                    : `<span class="text-muted small">Belum didelegasikan</span>`
            },
            {
                data: null,
                render: row => {
                    let s = row.start_date ? row.start_date.substring(0, 10) : '-';
                    let e = row.end_date ? row.end_date.substring(0, 10) : '-';
                    return `<small class="text-nowrap">${s} s/d ${e}</small>`;
                }
            },
            {
                data: null,
                render: row => {
                    let cnt = row.realizations_count || 0;
                    let sumVal = Number(row.realizations_sum_achieved_value || 0).toLocaleString('id-ID');
                    return `<span class="badge bg-info-subtle text-info fw-semibold">${cnt} Realisasi (${sumVal})</span>`;
                }
            },
            {
                data: null,
                render: row => row.status
                    ? `<span class="badge text-white" style="background:${row.status.color_hex || '#64748b'}">${row.status.name}</span>`
                    : `<span class="badge bg-secondary-subtle text-secondary">Draft</span>`
            },
            {
                data: null,
                orderable: false,
                className: 'text-center',
                render: row => {
                    let json = encodeURIComponent(JSON.stringify(row));
                    return `
                        <button type="button" class="btn btn-sm btn-light-primary text-primary btn-edit-plan" data-json="${json}" title="Edit"><i class="ti ti-edit"></i></button>
                        <button type="button" class="btn btn-sm btn-light-danger text-danger btn-delete-plan" data-id="${row.id}" title="Hapus"><i class="ti ti-trash"></i></button>
                    `;
                }
            }
        ]
    });

    $('#filter_target_id, #filter_status_id').change(() => table.ajax.reload());
    $('#btn-reload-plans').click(() => table.ajax.reload(null, false));

    $('#btn-add-plan').click(function() {
        $('#form-plan')[0].reset();
        $('#plan_id').val('');
        $('#input_target_id, #input_pic_user_id').val('').trigger('change');
        $('#modal-plan-title').text('Tambah Rencana Kerja Unit');
        $('#modal-plan').modal('show');
    });

    $(document).on('click', '.btn-edit-plan', function() {
        let row = JSON.parse(decodeURIComponent($(this).data('json')));
        $('#plan_id').val(row.id);
        $('#modal-plan-title').text('Edit Rencana Kerja');
        $('#input_target_id').val(row.program_unit_target_id || '').trigger('change');
        $('#input_activity_name').val(row.activity_name || '');
        $('#input_pic_user_id').val(row.pic_user_id || '').trigger('change');
        $('#input_status_id').val(row.status_id || '');
        $('#input_start_date').val(row.start_date ? row.start_date.substring(0, 10) : '');
        $('#input_end_date').val(row.end_date ? row.end_date.substring(0, 10) : '');
        $('#input_budget_needed').val(row.budget_needed || 0);
        $('#modal-plan').modal('show');
    });

    $('#form-plan').submit(function(e) {
        e.preventDefault();
        let id = $('#plan_id').val();
        let url = id
            ? "{{ route('rektor.ajax.action-plans.update', ':id') }}".replace(':id', id)
            : "{{ route('rektor.ajax.action-plans.store') }}";

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _method: id ? 'PUT' : 'POST',
                program_unit_target_id: $('#input_target_id').val(),
                activity_name: $('#input_activity_name').val(),
                pic_user_id: $('#input_pic_user_id').val() || null,
                status_id: $('#input_status_id').val() || null,
                start_date: $('#input_start_date').val() || null,
                end_date: $('#input_end_date').val() || null,
                budget_needed: $('#input_budget_needed').val() || 0
            },
            success: res => {
                $('#modal-plan').modal('hide');
                table.ajax.reload(null, false);
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message || 'Rencana kerja disimpan.', timer: 1600, showConfirmButton: false });
            },
            error: xhr => {
                Swal.fire('Gagal', xhr.responseJSON?.message || 'Periksa kembali isian Anda.', 'error');
            }
        });
    });

    $(document).on('click', '.btn-delete-plan', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Rencana Kerja?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        }).then(res => {
            if (!res.isConfirmed) return;
            $.ajax({
                url: "{{ route('rektor.ajax.action-plans.destroy', ':id') }}".replace(':id', id),
                type: 'POST',
                data: { _method: 'DELETE' },
                success: () => {
                    table.ajax.reload(null, false);
                    Swal.fire({ icon: 'success', title: 'Terhapus', timer: 1400, showConfirmButton: false });
                }
            });
        });
    });
});
</script>
@endpush
