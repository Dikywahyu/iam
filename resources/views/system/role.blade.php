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

<div class="modal fade" id="RoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <form id="roleForm">
                @csrf
                <input type="hidden" name="id" id="role_id"> {{-- untuk edit --}}
                <div class="modal-header">
                    <h5 class="modal-title">Form Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="role_name" class="form-label">Nama Role</label>
                        <input type="text" name="name" id="role_name" class="form-control" required>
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

<div class="modal fade" id="RolePermissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info p-3 sticky-top">
                <h5 class="modal-title text-white fw-bold fs-4">
                    <i class="ti ti-settings me-2"></i>Hak Akses Role
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="rolePermissionForm" class="d-flex flex-column h-100">
                @csrf
                <input type="hidden" id="permission_role_id">
                <div class="modal-body p-3 bg-light">
                    {{-- Alert kecil agar user paham --}}
                    <div class="alert alert-light-info text-info border-0 mb-3 py-2 px-3 sm-small">
                        <i class="ti ti-info-circle me-1"></i> Pilih izin akses untuk role ini.
                    </div>
                    
                    {{-- Baris utama untuk Grid 2-3 Kolom --}}
                    <div id="permissionList" class="row g-2">
                        {{-- Data dimuat via JS --}}
                    </div>
                </div>
                <div class="modal-footer bg-white p-3 shadow-sm sticky-bottom">
                    <button type="submit" class="btn btn-info text-white w-100 py-2 fw-semibold">
                        <i class="ti ti-check me-1"></i> Simpan Perubahan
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
                url: '{{ route("role.index") }}',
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
                    $('#roleForm')[0].reset();
                    $("#RoleModal").modal('show');
                    $("#role_name").val("").change();
                    $("#role_id").val("").change();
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
                            <button class="btn btn-sm btn-warning editRoleBtn" data-id="${row.id}">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-info editRolePermissionBtn" data-id="${row.id}" data-name="${row.name}">
                                Permission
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

        // buka modal untuk edit role
        $(document).on('click', '.editRoleBtn', function() {
            const id = $(this).data('id');
            $.get('/roles/' + id, function(res) {
                $('#role_id').val(res.id);
                $('#role_name').val(res.name);
                $('#RoleModal').modal('show');
            });
        });

        // simpan (insert/update) role
        $('#roleForm').on('submit', function(e) {
            e.preventDefault();

            const id = $('#role_id').val();
            const url = id ? `/roles/${id}` : '/roles';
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
                    $('#RoleModal').modal('hide');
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

@push('scripts')
<script>
    $(document).on('click', '.editRolePermissionBtn', function() {
        const roleId = $(this).data('id');
        $('#permission_role_id').val(roleId);

        // Get permissions for role
        $.get(`/roles/${roleId}/permissions`, function(res) {
            const allPermissions = res.all;
            const granted = res.granted;

            let html = '';
            allPermissions.forEach(permission => {
                const checked = granted.includes(permission.name) ? 'checked' : '';
                html += `
                <div class="col-md-4 mb-2">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="permissions[]" value="${permission.name}" ${checked}>
                    <label class="form-check-label">${permission.name}</label>
                  </div>
                </div>
            `;
            });

            $('#permissionList').html(html);
            $('#RolePermissionModal').modal('show');
        });
    });

    $('#rolePermissionForm').on('submit', function(e) {
        e.preventDefault();
        const roleId = $('#permission_role_id').val();

        $.ajax({
            url: `/roles/${roleId}/permissions`,
            type: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                Swal.fire({
                    icon: "success", // pakai "icon", bukan "type" di versi terbaru
                    title: "Data berhasil disimpan",
                    showConfirmButton: false,
                    timer: 1500
                });
                $('#RolePermissionModal').modal('hide');
            },
            error: function() {
                Swal.fire({
                    type: "error",
                    title: "Oops...",
                    text: "Something went wrong!",
                    footer: "<a href>Why do I have this issue?</a>",
                });
            }
        });
    });
</script>
@endpush


@endsection