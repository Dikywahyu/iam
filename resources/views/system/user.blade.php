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
                    <table id="usersTable" class="table table-bordered w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="UserRoleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Role untuk <span id="userRoleName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="userRoleForm">
                @csrf
                <input type="hidden" id="user_role_id">
                <div class="modal-body" id="userRoleList">
                    {{-- Role checkboxes will be loaded here --}}
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>


@push('scripts')
<script>
    $(document).ready(function() {

        $(document).on('click', '.editUserRoleBtn', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            $('#user_role_id').val(id);
            $('#userRoleName').text(name);

            $.get(`/users/${id}/roles`, function(res) {
                let html = '';
                res.all.forEach(role => {
                    const checked = res.assigned.includes(role.name) ? 'checked' : '';
                    html += `
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="roles[]" value="${role.name}" ${checked}>
                <label class="form-check-label">${role.name}</label>
              </div>
            `;
                });
                $('#userRoleList').html(html);
                $('#UserRoleModal').modal('show');
            });
        });

        $('#userRoleForm').on('submit', function(e) {
            e.preventDefault();
            const id = $('#user_role_id').val();

            $.ajax({
                url: `/users/${id}/roles`,
                method: 'POST',
                data: $(this).serialize(),
                success: res => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Role berhasil diperbarui',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    $('#UserRoleModal').modal('hide');
                    $('#usersTable').DataTable().ajax.reload();
                },
                error: () => Swal.fire({
                    icon: 'error',
                    title: 'Gagal memperbarui role'
                })
            });
        });

        $('#usersTable').on('click', '.decryptPasswordBtn', function() {
            const userId = $(this).data('id');

            $.ajax({
                url: `/users/${userId}/decrypt-password`,
                type: 'GET',
                success: function(res) {
                    Swal.fire({
                        title: 'Decrypted Password',
                        text: res.password,
                        icon: 'info'
                    });
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Terjadi kesalahan.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: msg
                    });
                }
            });
        });

        var table = $('#usersTable').DataTable({
            responsive: true,
            ajax: {
                url: '{{ route("users.json") }}',
                dataSrc: '', // karena JSON-nya langsung berupa array
            },
            buttons: ["copy", "csv", "excel", "pdf", "print", {
                className: 'buttons-reload',
                text: 'Reload',
                action: function(e, dt, node, config) {
                    table.ajax.reload();
                }
            }],
            columns: [{
                    data: 'id'
                },
                {
                    data: 'name'
                },
                {
                    data: 'email'
                },
                {
                    data: 'roles',
                    render: d => d.join(', ')
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return ` 
                  <button class="btn btn-info btn-sm editUserRoleBtn" data-id="${row.hashid}" data-name="${row.name}">Role</button>
                  <button class="btn btn-secondary btn-sm decryptPasswordBtn" data-id="${row.hashid}">PW</button>
                `;
                    },
                    orderable: false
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
                $('#permissions_id').val(res.hashid);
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