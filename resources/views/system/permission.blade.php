@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">

        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">{{ $title ?? 'Dashboar' }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a class="text-muted text-decoration-none" href="#">Home</a>
                                </li>
                                <li class="breadcrumb-item" aria-current="page">{{ $title ?? 'Dashboar' }}</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-3">
                        <div class="text-center mb-n5">
                            <img src="{{ asset('adm/assets/images/breadcrumb/ChatBc.png') }}" alt="modernize-img" class="img-fluid mb-n4" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dataPermission" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Guard</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="permissionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <form id="permissionsForm">
                @csrf
                <input type="hidden" name="id" id="permissions_id"> {{-- untuk edit --}}
                <div class="modal-header">
                    <h5 class="modal-title">Form permissions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="permissions_name" class="form-label">Nama permissions</label>
                        <input type="text" name="name" id="permissions_name" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>



@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#dataPermission').DataTable({
            responsive: true,
            ajax: {
                url: '{{ route("permissions.index") }}',
                dataSrc: '', // karena JSON-nya langsung berupa array
            },
            buttons: ["copy", "csv", "excel", "pdf", "print", {
                className: 'buttons-reload',
                text: 'Reload',
                action: function(e, dt, node, config) {
                    table.ajax.reload();
                }
            }, {
                className: 'buttons-tambah',
                text: 'Tambah Data',
                action: function(e, dt, node, config) {
                    $('#permissionsForm')[0].reset();
                    $("#permissionsModal").modal('show');
                    $("#permissions_name").val("").change();
                    $("#permissions_id").val("").change();
                }
            }],
            columns: [{
                    data: 'id',
                    name: 'ID'
                },
                {
                    data: 'name',
                    name: 'Name'
                },
                {
                    data: 'guard_name',
                    name: 'Guard Name'
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                    <button class="btn btn-sm btn-warning editpermissionsBtn" data-id="${row.id}">
                        Edit
                    </button>
                `;
                    },
                    orderable: false,
                    searchable: false
                }
            ],
            responsive: true,
            autoWidth: false,
            dom: "lBfrtip", // urutan: length menu → buttons → filter → ...
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"],
            ],
        });

        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print").addClass("btn btn-primary me-1 mt-2 mb-2");

        // buka modal untuk edit permissions
        $(document).on('click', '.editpermissionsBtn', function() {
            const id = $(this).data('id');
            $.get('/permissions/' + id, function(res) {
                $('#permissions_id').val(res.id);
                $('#permissions_name').val(res.name);
                $('#permissionsModal').modal('show');
            });
        });

        // simpan (insert/update) permissions
        $('#permissionsForm').on('submit', function(e) {
            e.preventDefault();

            const id = $('#permissions_id').val();
            const url = id ? `/permissions/${id}` : '/permissions';
            const method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({
                        icon: "success", // pakai "icon", bukan "type" di versi terbaru
                        title: "Data berhasil disimpan",
                        showConfirmButton: false,
                        timer: 1500
                    });
                    $('#permissionsModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    console.error(xhr);
                    Swal.fire({
                        type: "error",
                        title: "Oops...",
                        text: "Something went wrong!",
                        footer: "<a href>Why do I have this issue?</a>",
                    });
                }
            });
        });
    });
</script>
@endpush


@endsection