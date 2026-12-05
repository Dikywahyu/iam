@extends('layouts.app')

@section('title', 'Periode Gaji')

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Manajemen Periode Gaji</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">Kepegawaian</li>
                            <li class="breadcrumb-item active" aria-current="page">Periode Gaji</li>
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
                <h4 class="card-title mb-0">Daftar Periode Gaji</h4>
                <div class="d-flex align-items-center gap-2">
                    <button id="btn-add" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-plus fs-4"></i> <span>Tambah Periode</span>
                    </button>
                    <button id="btn-reload" class="btn btn-primary btn-light-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="periode_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Periode</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modal-periode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-periode">
            @csrf
            <input type="hidden" name="id" id="input_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">Tambah Periode Gaji</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Periode</label>
                        <input type="text" class="form-control" name="nama" id="input_nama" required placeholder="Contoh: Periode Mei 2026">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="start_date" id="input_start_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Selesai</label>
                        <input type="date" class="form-control" name="end_date" id="input_end_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select class="form-select" name="status" id="input_status" required>
                            <option value="draft">Draft</option>
                            <option value="open">Open (Dibuka)</option>
                            <option value="closed">Closed (Ditutup)</option>
                        </select>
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
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var table = $('#periode_table').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: "{{ route('kepegawaian.periode_gaji.data') }}",
                dataSrc: 'data'
            },
            columns: [
                { data: null, render: (data, type, row, meta) => meta.row + 1, className: 'text-center' },
                { data: 'nama', render: val => `<h6 class="fw-semibold mb-0">${val}</h6>` },
                { data: 'start_date' },
                { data: 'end_date' },
                { 
                    data: 'status', 
                    render: val => {
                        if(val === 'open') return '<span class="badge bg-success-subtle text-success">Open</span>';
                        if(val === 'closed') return '<span class="badge bg-danger-subtle text-danger">Closed</span>';
                        return '<span class="badge bg-warning-subtle text-warning">Draft</span>';
                    } 
                },
                {
                    data: null,
                    orderable: false,
                    render: function(data) {
                        return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><button class="dropdown-item btn-edit" data-id="${data.id}" data-nama="${data.nama}" data-start_date="${data.start_date}" data-end_date="${data.end_date}" data-status="${data.status}"><i class="ti ti-edit fs-4 me-2"></i> Edit</button></li>
                                <li><button class="dropdown-item text-danger btn-delete" data-id="${data.id}"><i class="ti ti-trash fs-4 me-2"></i> Hapus</button></li>
                            </ul>
                        </div>`;
                    }
                }
            ]
        });

        $('#btn-add').click(function() {
            $('#form-periode')[0].reset();
            $('#input_id').val('');
            $('#modal-title').text('Tambah Periode Gaji');
            $('#modal-periode').modal('show');
        });

        $(document).on('click', '.btn-edit', function() {
            let btn = $(this);
            $('#input_id').val(btn.data('id'));
            $('#input_nama').val(btn.data('nama'));
            $('#input_start_date').val(btn.data('start_date'));
            $('#input_end_date').val(btn.data('end_date'));
            $('#input_status').val(btn.data('status'));
            $('#modal-title').text('Edit Periode Gaji');
            $('#modal-periode').modal('show');
        });

        $('#form-periode').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('kepegawaian.periode_gaji.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $('#modal-periode').modal('hide');
                    Swal.fire({ title: 'Berhasil!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    Swal.fire('Gagal', xhr.responseJSON.message || 'Terjadi kesalahan.', 'error');
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Hapus Periode?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/kepegawaian/periode-gaji/${id}`,
                        type: "DELETE",
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            Swal.fire({ title: 'Terhapus!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                            table.ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus data.', 'error');
                        }
                    });
                }
            });
        });

        $('#btn-reload').click(() => table.ajax.reload(null, false));
    });
</script>
@endpush