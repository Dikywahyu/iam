<!-- View: feeder.referensi.jenissertifikasi -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">{{ $title ?? 'Referensi Jenis Sertifikasi' }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="#">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">{{ $title ?? 'Referensi Jenis Sertifikasi' }}</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-3">
                        <div class="text-center mb-n5">
                            <img src="{{ asset('adm/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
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
                    <table id="tableJenisSertifikasi" class="table w-100 table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>ID Jenis Sertifikasi</th>
                                <th>Nama Jenis Sertifikasi</th>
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
        var table = $('#tableJenisSertifikasi').DataTable({
            responsive: true,
            autoWidth: false,
            ajax: {
                url: '{{ route("campus.showjenissertifikasi") }}',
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
                        title: 'Sinkronisasi...',
                        text: 'Mengambil data Jenis Sertifikasi dari Feeder.',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    $.get(`/campus/getjenissertifikasi`, function(res) {
                        Swal.close();
                        table.ajax.reload();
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
                    data: 'id_jenis_sertifikasi'
                },
                {
                    data: 'nama_jenis_sertifikasi'
                }
            ],
        });
        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print, .buttons-reload, .buttons-tambah")
            .addClass("btn btn-primary me-1 mt-2 mb-2");
    });
</script>
@endpush
@endsection