<!-- View: feeder.referensi.kurikulum -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">{{ $title ?? 'Referensi Kurikulum' }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="#">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">{{ $title ?? 'Referensi Kurikulum' }}</li>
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
                    <table id="tableKurikulum" class="table w-100 table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Kurikulum</th>
                                <th>Program Studi</th>
                                <th>Semester</th>
                                <th>SKS Lulus</th>
                                <th>SKS Wajib</th>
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
        var table = $('#tableKurikulum').DataTable({
            responsive: true,
            autoWidth: false,
            ajax: {
                url: '{{ route("campus.showkurikulum") }}', // Pastikan route ini sudah didefinisikan
                dataSrc: 'data',
            },
            dom: "lBfrtip",
            buttons: ["copy", "csv", "excel", "pdf", "print", {
                className: 'buttons-reload',
                text: 'Reload',
                action: function(e, dt, node, config) {
                    table.ajax.reload();
                }
            }],
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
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
                    data: 'id_semester'
                },
                {
                    data: 'jumlah_sks_lulus'
                },
                {
                    data: 'jumlah_sks_wajib'
                }
            ],
        });
        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print, .buttons-reload")
            .addClass("btn btn-primary me-1 mt-2 mb-2");
    });
</script>
@endpush
@endsection