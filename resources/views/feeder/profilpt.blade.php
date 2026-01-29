<!-- View: feeder.profilpt -->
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
                                <th>kode</th>
                                <th>Nama</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th>Website</th>
                                <th>jalan</th>
                                <th>dusun</th>
                                <th>rt rw</th>
                                <th>kelurahan</th>
                                <th>kode pos</th>
                                <th>nama wilayah</th>
                                <th>lintang bujur</th>
                                <th>luas tanah milik</th>
                                <th>luas tanah bukan milik</th>
                                <th>sk pendirian</th>
                                <th>tanggal sk pendirian</th>
                                <th>nama status milik</th>
                                <th>status perguruan tinggi</th>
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
        var table = $('#dataPermission').DataTable({
            responsive: true,
            ajax: {
                url: '{{ route("profilpt.index") }}',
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
                    $.get(`/campus/profil`, function(res) {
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
                    data: 'kode_perguruan_tinggi'
                },
                {
                    data: 'nama_perguruan_tinggi'
                },
                {
                    data: 'telepon'
                },
                {
                    data: 'email'
                },
                {
                    data: 'website'
                },
                {
                    data: 'jalan'
                },
                {
                    data: 'dusun'
                },
                {
                    data: 'rt_rw'
                },
                {
                    data: 'kelurahan'
                },
                {
                    data: 'kode_pos'
                },
                {
                    data: 'nama_wilayah'
                },
                {
                    data: 'lintang_bujur'
                },
                {
                    data: 'luas_tanah_milik'
                },
                {
                    data: 'luas_tanah_bukan_milik'
                },
                {
                    data: 'sk_pendirian'
                },
                {
                    data: 'tanggal_sk_pendirian'
                },
                {
                    data: 'nama_status_milik'
                },
                {
                    data: 'status_perguruan_tinggi'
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

    });
</script>
@endpush



@endsection