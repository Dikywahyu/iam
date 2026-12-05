@extends('layouts.app')

@section('title', 'Master Jabatan Fungsional')

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <h4 class="fw-semibold mb-8">Master Jabatan Fungsional</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item" aria-current="page">Kepegawaian</li>
                    <li class="breadcrumb-item active" aria-current="page">Jabatan Fungsional</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Daftar Jabatan Fungsional</h4>
                <button id="btn-add" class="btn btn-primary d-flex align-items-center gap-2">
                    <i class="ti ti-plus fs-4"></i> <span>Tambah Jabatan</span>
                </button>
            </div>

            <div class="table-responsive">
                <table id="table_jf" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Kode</th>
                            <th>Nama Jabatan Fungsional</th>
                            <th>Angka Kredit</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form Master -->
<div class="modal fade" id="modal-jf" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-jf">
            @csrf
            <input type="hidden" name="id" id="input_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="modal-title">Tambah Jabatan Fungsional</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Jabatan</label>
                        <input type="text" class="form-control" name="kode" id="input_kode" required placeholder="Contoh: AA, L, LK, GB">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Jabatan Fungsional</label>
                        <input type="text" class="form-control" name="nama" id="input_nama" required placeholder="Contoh: Asisten Ahli">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Angka Kredit</label>
                        <input type="number" class="form-control" name="angka_kredit" id="input_angka_kredit" value="0">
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
        var table = $('#table_jf').DataTable({
            processing: true,
            serverSide: false,
            ajax: "{{ route('kepegawaian.jabatan_fungsional.data') }}",
            columns: [
                { data: null, render: (data, type, row, meta) => meta.row + 1, className: 'text-center' },
                { data: 'kode', render: val => `<span class="fw-bold">${val}</span>` },
                { data: 'nama' },
                { data: 'angka_kredit' },
                {
                    data: null,
                    orderable: false,
                    className: 'text-center',
                    render: function(data) {
                        return `
                        <button class="btn btn-sm btn-warning text-white btn-edit" data-id="${data.id}" data-kode="${data.kode}" data-nama="${data.nama}" data-angka_kredit="${data.angka_kredit}"><i class="ti ti-edit"></i></button>
                        <button class="btn btn-sm btn-danger btn-delete" data-id="${data.id}"><i class="ti ti-trash"></i></button>`;
                    }
                }
            ]
        });

        $('#btn-add').click(function() {
            $('#form-jf')[0].reset();
            $('#input_id').val('');
            $('#modal-title').text('Tambah Jabatan Fungsional');
            $('#modal-jf').modal('show');
        });

        $(document).on('click', '.btn-edit', function() {
            let btn = $(this);
            $('#input_id').val(btn.data('id'));
            $('#input_kode').val(btn.data('kode'));
            $('#input_nama').val(btn.data('nama'));
            $('#input_angka_kredit').val(btn.data('angka_kredit'));
            $('#modal-title').text('Edit Jabatan Fungsional');
            $('#modal-jf').modal('show');
        });

        $('#form-jf').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('kepegawaian.jabatan_fungsional.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $('#modal-jf').modal('hide');
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, timer: 2000, showConfirmButton: false });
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
                title: 'Hapus Data?',
                text: "Data master jabatan fungsional ini akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/kepegawaian/jabatan-fungsional/${id}`,
                        type: "DELETE",
                        data: { "_token": "{{ csrf_token() }}" },
                        success: function(res) {
                            Swal.fire({ icon: 'success', title: 'Terhapus!', text: res.message, timer: 2000, showConfirmButton: false });
                            table.ajax.reload(null, false);
                        }
                    });
                }
            });
        });
    });
</script>
@endpush