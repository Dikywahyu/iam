<!-- View: feeder.referensi.bentukpendidikan -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">{{ $title ?? 'Referensi Bentuk Pendidikan' }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a class="text-muted text-decoration-none" href="#">Home</a>
                                </li>
                                <li class="breadcrumb-item" aria-current="page">{{ $title ?? 'Referensi Bentuk Pendidikan' }}</li>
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
                    <table id="tableBentukPendidikan" class="table w-100 table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>ID Bentuk Pendidikan</th>
                                <th>Nama Bentuk Pendidikan</th>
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
        var table = $('#tableBentukPendidikan').DataTable({
            responsive: true,
            autoWidth: false, // Penting untuk responsivitas
            ajax: {
                url: '{{ route("campus.showbentukpendidikan") }}',
                dataSrc: 'data',
            },
            dom: "lBfrtip",
            buttons: ["copy", "csv", "excel", "pdf", "print", {
                className: 'buttons-reload',
                text: 'Reload',
                action: function(e, dt, node, config) {
                    table.ajax.reload();
                }
            }, {
                className: 'buttons-tambah',
                text: 'Sync Feeder',
                action: function(e, dt, node, config) {
                    Swal.fire({
                        title: 'Sinkronisasi Data...',
                        text: 'Mengambil data Bentuk Pendidikan dari Feeder.',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.get(`/campus/getbentukpendidikan`, function(res) {
                        if (res.error_code == 0) {
                            Swal.fire({
                                icon: "success",
                                title: "Berhasil",
                                text: "Data berhasil diperbarui",
                                timer: 1500,
                                showConfirmButton: false
                            });
                            table.ajax.reload();
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Gagal",
                                text: res.error_desc
                            });
                        }
                    });
                }
            }],
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'id_bentuk_pendidikan'
                },
                {
                    data: 'nama_bentuk_pendidikan'
                },
            ],
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
        });

        // Styling buttons agar seragam dengan template Modernize
        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print, .buttons-reload, .buttons-tambah")
            .addClass("btn btn-primary me-1 mt-2 mb-2");
    });
</script>
@endpush
@endsection