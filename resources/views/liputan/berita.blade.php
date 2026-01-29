<!-- View: liputan.berita -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">{{ $title ?? 'Postingan' }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a class="text-muted text-decoration-none" href="#">Home</a>
                                </li>
                                <li class="breadcrumb-item" aria-current="page">Postingan</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-3 text-center mb-n5">
                        <img src="{{ asset('adm/assets/images/breadcrumb/ChatBc.png') }}" alt="image" class="img-fluid mb-n4" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dataPost" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kegitan</th>
                                <th>Keywords</th>
                                <th>Penulis</th>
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

{{-- Modal --}}
<div class="modal fade" id="PostModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Form Postingan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="postForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" id="post_id">
                    <div class="mb-3">
                        <label for="post_title" class="form-label">Nama Kegitan</label>
                        <input type="text" name="title" id="post_title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="post_keywords" class="form-label">Tag (<small style="color:red">pisahkan ,</small>)</label>
                        <input type="text" name="keywords" id="post_keywords" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="post_description" class="form-label">Deskripsi</label>
                        <textarea name="description" id="post_description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Konten</label>
                        <textarea name="content" id="content" class="form-control" rows="10" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="post_image" class="form-label">Gambar</label>
                        <input type="file" name="image" id="post_image" class="form-control" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" form="postForm">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endpush


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
    $(function() {

        $('#content').summernote({
            placeholder: 'Tulis konten postingan di sini...',
            tabsize: 2,
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        const table = $('#dataPost').DataTable({
            responsive: true,
            ajax: {
                url: '{{ url("liputan/beritas") }}',
                dataSrc: 'data'
            },
            columns: [{
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + 1;
                }
            }, {
                data: 'title'
            }, {
                data: 'keywords',
                defaultContent: 'N/A'
            }, {
                data: 'user.name',
                defaultContent: 'N/A'
            }, {
                data: null,
                render: function(data) {
                    return `
                        <button class="btn btn-warning btn-sm editBtn" data-id="${data.hashid}">Edit</button>
                        <button class="btn btn-danger btn-sm deleteBtn" data-id="${data.hashid}">Hapus</button>
                    `;
                },
                orderable: false,
                searchable: false
            }],
            dom: "lBfrtip",
            buttons: [{
                className: 'buttons-reload',
                text: 'Reload',
                action: function(e, dt, node, config) {
                    dt.ajax.reload();
                }
            }, {
                text: 'Tambah Postingan',
                className: 'btn btn-primary mb-2 mt-2',
                action: function() {
                    $('#postForm')[0].reset();
                    $('#post_id').val('');
                    $('#post_image').attr('required', 'required');

                    $('#PostModal').modal('show');
                }
            }]
        });


        $('#postForm').on('submit', function(e) {
            e.preventDefault();

            // Get the Summernote content
            const content = $('#content').summernote('code');

            // Check if the content is empty using the isEmpty method
            if ($('#content').summernote('isEmpty')) {
                Swal.fire('Gagal!', 'Konten tidak boleh kosong.', 'error');
                return; // Stop the form submission
            }

            const id = $('#post_id').val();
            const url = id ? `{{ url('liputan/beritas') }}/${id}` : `{{ url('liputan/beritas') }}`;

            const formData = new FormData(this);
            formData.set('content', content);
            if (id) {
                formData.append('_method', 'PUT');
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    Swal.fire('Berhasil!', res.message, 'success');
                    $('#PostModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    console.log(xhr)
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = 'Gagal menyimpan data.';
                    if (errors) {
                        errorMessage = Object.values(errors).join('<br>');
                    }
                    Swal.fire('Gagal!', errorMessage, 'error');
                }
            });
        });

        $(document).on('click', '.editBtn', function() {
            const id = $(this).data('id');
            $.get(`{{ url('liputan/beritas') }}/${id}/edit`, function(res) {
                const d = res.data;
                $('#post_id').val(d.hashid);
                $('#post_title').val(d.title);
                $('#post_slug').val(d.slug);
                $('#post_keywords').val(d.keywords);
                $('#post_description').val(d.description);
                $('#content').summernote('code', d.content);
                $('#post_image').removeAttr('required');


                $('#PostModal').modal('show');
            });
        });

        $(document).on('click', '.deleteBtn', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ url('liputan/beritas') }}/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(res) {
                            Swal.fire('Terhapus!', res.message, 'success');
                            table.ajax.reload();
                        },
                        error: function() {
                            Swal.fire('Gagal!', 'Data tidak dapat dihapus.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>
@endpush