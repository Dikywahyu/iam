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

    <div class="modal fade" id="permissionsModal" tabindex="-1" aria-labelledby="permissionsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary rounded-top">
                    <h5 class="modal-title text-white fw-semibold" id="permissionsModalLabel">
                        <i class="ti ti-shield-check me-2"></i>Form Permissions
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="permissionsForm">
                    @csrf
                    <input type="hidden" name="id" id="permissions_id">
                    <div class="modal-body p-4">
                        <div class="mb-4">
                            <label for="permissions_name" class="form-label fw-bold text-dark">Nama Permission</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="ti ti-key"></i>
                                </span>
                                <input type="text" name="name" id="permissions_name" 
                                    class="form-control border-start-0 ps-0 bg-light" 
                                    placeholder="Contoh: manage.users" required>
                            </div>
                            <div class="form-text mt-2">
                                Gunakan format <code>modul.aksi</code> untuk konsistensi.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 p-4 pt-0">
                        <button type="button" class="btn btn-light-danger text-danger font-medium" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="ti ti-device-floppy me-1"></i> Simpan Data
                        </button>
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
                    // Di dalam columns DataTables Anda, ubah bagian render:
                    {
                        data: null,
                        render: function(data, type, row) {
                            return `
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-light-warning text-warning editpermissionsBtn" 
                                        data-id="${row.id}" data-bs-toggle="tooltip" title="Edit Data">
                                        <i class="ti ti-edit fs-5"></i>
                                    </button>
                                    <button class="btn btn-sm btn-light-danger text-danger deletePermissionsBtn" 
                                        data-id="${row.id}" data-bs-toggle="tooltip" title="Hapus Data">
                                        <i class="ti ti-trash fs-5"></i>
                                    </button>
                                </div>
                            `;
                        },
                        orderable: false,
                        searchable: false,
                        className: "text-center"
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