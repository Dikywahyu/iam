<!-- View: feeder.dosen.datadetailpenugasandosen -->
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
                                <th>No </th>
                                <th>JK</th>
                                <th>Dosen</th>
                                <th>Tahun Ajaran</th>
                                <th>Perguruan Tinggi</th>
                                <th>Program Studi</th>
                                <th>Nomor Surat Tugas</th>
                                <th>Tanggal Surat Tugas</th>
                                <th>Mulai Surat Tugas</th>
                                <th>TGL Create</th>
                                <th>TGL Keluar</th>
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
        function getIdDosenFromUrl() {
            var path = window.location.pathname;
            var segments = path.split('/');
            var id_dosen = segments.pop();

            return id_dosen;
        }

        // -----------------------------------------------------------

        // Panggil fungsi untuk mendapatkan ID
        var id_dosen_saat_ini = getIdDosenFromUrl();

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


        $('#filterStatus, #filterProdi  ').on('change', function() {
            table.ajax.reload();
        });

        $('#resetFilter').on('click', function() {
            $('#filterStatus, #filterProdi ').val('');
            table.ajax.reload();
        });

        var table = $('#dataPermission').DataTable({
            responsive: true,
            ajax: {
                url: '{{ route("campus.idatadetailpenugasandosen") }}',
                dataSrc: 'data',
                data: function(d) {
                    d.id_dosen = id_dosen_saat_ini;
                }
            },
            buttons: ["copy", "csv", "excel", "pdf", "print", {
                className: 'buttons-reload',
                text: 'Reload',
                action: function(e, dt, node, config) {
                    table.ajax.reload();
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
                    data: 'jk'
                },
                {
                    data: 'nama_dosen'
                },
                {
                    data: 'nama_tahun_ajaran'
                },
                {
                    data: 'nama_perguruan_tinggi'
                },
                {
                    data: 'nama_program_studi'
                },
                {
                    data: 'nomor_surat_tugas'
                },
                {
                    data: 'tanggal_surat_tugas'
                },
                {
                    data: 'mulai_surat_tugas'
                },
                {
                    data: 'tgl_create'
                },
                {
                    data: 'tgl_ptk_keluar'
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