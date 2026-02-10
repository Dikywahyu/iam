<!-- View: feeder.prodi -->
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
                                <th>No</th>
                                <th>Aksi</th>
                                <th>Kode Prodi</th>
                                <th>Nama Prodi</th>
                                <th>status</th>
                                <th>id jenjang pendidikan</th>
                                <th>nama jenjang pendidikan</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDosen" tabindex="-1" aria-labelledby="modalDosenLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDosenLabel">Tambah Data Dosen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formDosen">
                <div class="modal-body">
                    <input type="hidden" name="id_prodi" class="form-control" required>
                    <div class="mb-3">
                        <label class="form-label">Nama Prodi</label>
                        <input type="text" name="nama_program_studi_set_dosen" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih Dosen</label>
                        <select name="id_dosens[]" id="selectDosen" class="form-control" style="width: 100%" multiple="multiple">
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Dosen</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {

        $('#selectDosen').select2({
            dropdownParent: $('#modalDosen'),
            placeholder: "-- Pilih Dosen --",
            allowClear: true,
            multiple: true
        });

        function loadDosenOptions() {
            var url = "{{ route('dosenpt.index') }}";

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (Array.isArray(response.data)) {
                        var $select = $('#selectDosen');
                        $select.find('option:not(:first)').remove();
                        $.each(response.data, function(index, dosen) {
                            $select.append(
                                $('<option>', {
                                    value: dosen.hashid,
                                    text: dosen.nama_dosen
                                })
                            );
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error loading semesters:");
                }
            });
        }

        loadDosenOptions();

        var table = $('#dataPermission').DataTable({
            responsive: true,
            ajax: {
                url: '{{ route("prodipt.index") }}',
                dataSrc: 'data', // karena JSON-nya langsung berupa array
            },
            buttons: ["copy", "csv", "excel", "pdf", "print", {
                className: 'buttons-reload',
                text: 'Reload',
                action: function(e, dt, node, config) {
                    table.ajax.reload();
                }
            }, {
                className: 'buttons-tambah',
                text: 'Feeder',
                action: function(e, dt, node, config) {
                    Swal.fire({
                        title: 'Sedang Mengambil Data...',
                        text: 'Harap tunggu, proses ini sedang menghubungkan ke server feeder.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading(); // Menampilkan spinner loading
                        }
                    });
                    $.get(`/campus/getprodi`, function(res) {
                        console.log(res)
                        if (res.error_code == 0) {
                            Swal.fire({
                                icon: "success",
                                title: "Data berhasil di dapat",
                                showConfirmButton: false,
                                timer: 1500
                            });
                            table.ajax.reload();
                        } else {
                            Swal.fire({
                                type: "error",
                                title: "Oops...",
                                text: res.error_desc,
                                footer: "<a href>Why do I have this issue?</a>",
                            });
                        }
                    });
                }
            }],
            columns: [{
                    data: 'id'
                },
                {
                    // KOLOM AKSI UNTUK TRIGGER MODAL
                    data: null,
                    render: function(data, type, row) {
                        return `<button class="btn btn-sm btn-info btn-add-dosen" 
                                    data-id-prodi="${row.id_prodi}" 
                                    data-nama-prodi="${row.nama_program_studi}">
                                    <i class="ti ti-user-plus"></i> Set Dosen
                                </button>
                                <button class="btn btn-sm btn-danger  btn-kurikulum" 
                                    data-id-prodi="${row.id_prodi}" 
                                    data-nama-prodi="${row.nama_program_studi}">
                                    <i class="ti ti-note"></i> Matakuliah
                                </button><br>
                                <button class="btn btn-sm btn-primary mt-2 btn-kurikulum" 
                                    data-id-prodi="${row.id_prodi}" 
                                    data-nama-prodi="${row.nama_program_studi}">
                                    <i class="ti ti-search"></i> Kurikulum
                                </button> 
                                <button class="btn btn-sm btn-warning mt-2 btn-kurikulum" 
                                    data-id-prodi="${row.id_prodi}" 
                                    data-nama-prodi="${row.nama_program_studi}">
                                    <i class="ti ti-search"></i> Mahasiswa
                                </button> 
                                `;
                    }
                },
                {
                    data: 'kode_program_studi'
                },
                {
                    data: 'nama_program_studi'
                },
                {
                    data: 'status'
                },
                {
                    data: 'id_jenjang_pendidikan'
                },
                {
                    data: 'nama_jenjang_pendidikan'
                },
            ],
            responsive: true,
            autoWidth: false,
            dom: "lBfrtip", // urutan: length menu → buttons → filter → ...
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"],
            ],
        });

        $('#dataPermission').on('click', '.btn-add-dosen', function() {
            // Ambil data dari atribut tombol yang diklik
            let idProdi = $(this).data('id-prodi');
            let namaProdi = $(this).data('nama-prodi');

            // Isi input di dalam modal
            $('input[name="id_prodi"]').val(idProdi);
            $('input[name="nama_program_studi_set_dosen"]').val(namaProdi);

            // Reset select2 ke default
            $('#selectDosen').val(null).trigger('change');

            // Tampilkan modal
            $('#modalDosen').modal('show');
        });

        $('#formDosen').on('submit', function(e) {
            e.preventDefault();
            let formData = $(this).serialize();

            $.ajax({
                url: "{{ route('dosenpt.updateProdi') }}", // Buat route ini di backend
                method: "POST",
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    Swal.fire("Berhasil", "Dosen berhasil ditambahkan ke prodi", "success");
                    $('#modalDosen').modal('hide');
                },
                error: function() {
                    Swal.fire("Error", "Gagal menyimpan data", "error");
                }
            });
        });

        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print").addClass("btn btn-primary me-1 mt-2 mb-2");

    });
</script>
@endpush



@endsection