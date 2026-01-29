<!-- View: feeder.kurikulum -->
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
                <div class="row mb-3">

                    <div class="col-md-3">
                        <label>Prodi</label>
                        <select id="filterProdi" class="form-select mt-1">
                            <option value="">Semua</option>
                            <option value="insidental">Insidental</option>
                            <option value="rutin">Rutin</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Semester Mulai</label>
                        <select id="filterSemester" class="form-select mt-1">
                            <option value="">Semua</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button id="resetFilter" class="btn btn-secondary w-100">Reset</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="dataPermission" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>nama_kurikulum</th>
                                <th>nama_program_studi</th>
                                <th>semester_mulai_berlaku</th>
                                <th>jumlah_sks_lulus</th>
                                <th>jumlah_sks_wajib</th>
                                <th>jumlah_sks_pilihan</th>
                                <th>jumlah_sks_mata_kuliah_wajib</th>
                                <th>jumlah_sks_mata_kuliah_pilihan</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
    $(document).ready(function() {


        function loadProdi() {
            var url = "/campus/prodipt";

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (Array.isArray(response.data)) {
                        var $select = $('#filterProdi');
                        $select.find('option:not(:first)').remove();
                        $.each(response.data, function(index, prodi) {
                            $select.append(
                                $('<option>', {
                                    value: prodi.id_prodi,
                                    text: prodi.nama_program_studi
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

        loadProdi();

        function loadperiodes() {
            var url = '{{ route("kurikulumpt.index") }}';

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (Array.isArray(response.periodes)) {
                        var $select = $('#filterSemester');
                        $select.find('option:not(:first)').remove();
                        $.each(response.periodes, function(index, periodes) {
                            if (periodes.id_semester) {
                                $select.append(
                                    $('<option>', {
                                        value: periodes.id_semester,
                                        text: periodes.semester_mulai_berlaku
                                    })
                                );
                            }

                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error loading semesters:");
                }
            });
        }

        loadperiodes();

        $('  #filterProdi, #filterSemester ').on('change', function() {
            table.ajax.reload();
        });

        $('#resetFilter').on('click', function() {
            $('  #filterProdi, #filterSemester ').val('');
            table.ajax.reload();
        });

        var table = $('#dataPermission').DataTable({
            responsive: true,
            ajax: {
                url: '{{ route("kurikulumpt.index") }}',
                dataSrc: 'data',
                data: function(d) {
                    d.id_prodi = $('#filterProdi').val();
                    d.id_semester = $('#filterSemester').val();
                }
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
                    $.get(`/campus/getkurikulum`, function(res) {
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
                    // Kolom baru untuk Nomor Urut (No.)
                    data: null, // Beritahu DataTables bahwa kolom ini tidak mengambil data dari sumber (JSON)
                    name: 'No',
                    orderable: false, // Nonaktifkan pengurutan pada kolom ini
                    searchable: false, // Nonaktifkan pencarian pada kolom ini
                    title: 'No.',
                    render: function(data, type, row, meta) {
                        // Fungsi render akan menampilkan nomor urut baris
                        // meta.row adalah indeks baris (0-based)
                        // meta.settings._iDisplayStart adalah indeks awal halaman saat ini
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'nama_kurikulum'
                },
                {
                    data: 'nama_program_studi'
                },
                {
                    data: 'semester_mulai_berlaku'
                },
                {
                    data: 'jumlah_sks_lulus'
                },
                {
                    data: 'jumlah_sks_wajib'
                },
                {
                    data: 'jumlah_sks_pilihan'
                },
                {
                    data: 'jumlah_sks_mata_kuliah_wajib'
                },
                {
                    data: 'jumlah_sks_mata_kuliah_pilihan'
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

        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print").addClass("btn btn-primary me-1 mt-2 mb-2");

    });
</script>
@endpush



@endsection