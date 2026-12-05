@extends('layouts.app')

@section('title', 'Master Periode Renstra')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" />
<style>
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
                    <h4 class="fw-semibold mb-8">Master Periode Rencana Strategis (Renstra)</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('rektor.dashboard') }}">Rektorat</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Periode Renstra</li>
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
                <h4 class="card-title mb-0">Daftar Periode Renstra</h4>
                <div class="d-flex gap-2">
                    <button type="button" id="btn-add" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-plus fs-4"></i> <span>Tambah Periode</span>
                    </button>
                    <button type="button" id="btn-reload" class="btn btn-light-info text-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="w-100 overflow-hidden">
                <table id="renstra_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Periode Renstra</th>
                            <th>Rentang Tahun</th>
                            <th class="text-center">Status Aktif</th>
                            <th class="text-center" style="width: 70px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah / Edit Renstra --}}
<div class="modal fade" id="modal-renstra" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-renstra">
            @csrf
            <input type="hidden" id="renstra_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">Tambah Periode Renstra</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Periode <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="code" id="input_code" placeholder="Contoh: RENSTRA-2025-2029" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Periode <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="input_name" placeholder="Contoh: Renstra Tahap II 2025-2029" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tahun Mulai <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="start_year" id="input_start_year" min="2000" max="2099" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tahun Selesai <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="end_year" id="input_end_year" min="2000" max="2099" required>
                        </div>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="input_is_active" value="1">
                        <label class="form-check-label fw-semibold" for="input_is_active">Jadikan Periode Aktif Saat Ini</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-save">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });

    let table = $('#renstra_table').DataTable({
        autoWidth: false,
        processing: true,
        ajax: {
            url: "{{ route('rektor.ajax.renstra.index') }}",
            dataSrc: res => res.data || []
        },
        columns: [
            { data: 'code', render: val => `<code>${val}</code>` },
            { data: 'name', render: val => `<span class="fw-semibold">${val}</span>` },
            { data: null, render: row => `${row.start_year} - ${row.end_year}` },
            {
                data: 'is_active', className: 'text-center',
                render: val => val
                    ? '<span class="badge bg-success-subtle text-success fw-semibold"><i class="ti ti-check me-1"></i>Aktif</span>'
                    : '<span class="badge bg-secondary-subtle text-secondary">Non-Aktif</span>'
            },
            {
                data: null, orderable: false, className: 'text-center',
                render: row => {
                    let json = encodeURIComponent(JSON.stringify(row));
                    let activateBtn = !row.is_active
                        ? `<li><button type="button" class="dropdown-item text-success btn-activate" data-id="${row.id}"><i class="ti ti-circle-check me-2"></i>Set Aktif</button></li>`
                        : '';
                    return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                ${activateBtn}
                                <li><button type="button" class="dropdown-item btn-edit" data-json="${json}"><i class="ti ti-edit me-2"></i>Edit</button></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><button type="button" class="dropdown-item text-danger btn-delete" data-id="${row.id}"><i class="ti ti-trash me-2"></i>Hapus</button></li>
                            </ul>
                        </div>`;
                }
            }
        ],
        language: { search: "", searchPlaceholder: "Cari periode..." }
    });

    $('#btn-add').click(function() {
        $('#form-renstra')[0].reset();
        $('#renstra_id').val('');
        $('#modal-title').text('Tambah Periode Renstra');
        $('#modal-renstra').modal('show');
    });

    $(document).on('click', '.btn-edit', function() {
        let data = JSON.parse(decodeURIComponent($(this).data('json')));
        $('#renstra_id').val(data.id);
        $('#modal-title').text('Edit Periode Renstra');
        $('#input_code').val(data.code);
        $('#input_name').val(data.name);
        $('#input_start_year').val(data.start_year);
        $('#input_end_year').val(data.end_year);
        $('#input_is_active').prop('checked', !!data.is_active);
        $('#modal-renstra').modal('show');
    });

    $('#form-renstra').submit(function(e) {
        e.preventDefault();
        let id = $('#renstra_id').val();
        let url = id ? "{{ route('rektor.ajax.renstra.update', ':id') }}".replace(':id', id) : "{{ route('rektor.ajax.renstra.store') }}";
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url, type: method,
            data: {
                code: $('#input_code').val(),
                name: $('#input_name').val(),
                start_year: $('#input_start_year').val(),
                end_year: $('#input_end_year').val(),
                is_active: $('#input_is_active').is(':checked') ? 1 : 0
            },
            success: res => {
                $('#modal-renstra').modal('hide');
                Toast.fire({ icon: 'success', title: res.message });
                table.ajax.reload(null, false);
            },
            error: xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Validasi gagal', 'error')
        });
    });

    $(document).on('click', '.btn-activate', function() {
        let id = $(this).data('id');
        $.post("{{ route('rektor.ajax.renstra.activate', ':id') }}".replace(':id', id), function(res) {
            Toast.fire({ icon: 'success', title: res.message });
            table.ajax.reload(null, false);
        });
    });

    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Periode Renstra?', text: 'Data akan diarsipkan (soft delete).', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
        }).then(res => {
            if (res.isConfirmed) {
                $.ajax({
                    url: "{{ route('rektor.ajax.renstra.destroy', ':id') }}".replace(':id', id), type: 'DELETE',
                    success: r => { Toast.fire({ icon: 'success', title: r.message }); table.ajax.reload(null, false); }
                });
            }
        });
    });

    $('#btn-reload').click(() => table.ajax.reload(null, false));
});
</script>
@endpush