<!-- View: feeder.referensi.allpt -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <h4 class="fw-semibold mb-8">{{ $title ?? 'Referensi Perguruan Tinggi' }}</h4>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tableAllPT" class="table w-100 table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode PT</th>
                                <th>Nama Perguruan Tinggi</th>
                                <th>Singkat</th>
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
        var table = $('#tableAllPT').DataTable({
            responsive: true,
            autoWidth: false,
            ajax: {
                url: '{{ route("campus.showallpt") }}',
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
                    data: 'kode_perguruan_tinggi'
                },
                {
                    data: 'nama_perguruan_tinggi'
                },
                {
                    data: 'nama_singkat'
                },
            ],
        });
        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print, .buttons-reload")
            .addClass("btn btn-primary me-1 mt-2 mb-2");
    });
</script>
@endpush
@endsection