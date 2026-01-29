@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">{{ $title ?? 'Referensi Program Studi' }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a class="text-muted" href="#">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">{{ $title }}</li>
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
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Status Prodi</label>
                        <select id="filterStatus" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="A">Aktif</option>
                            <option value="H">Hapus</option>
                            <option value="N">Non-Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button id="resetFilter" class="btn btn-secondary w-100">Reset</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tableAllProdi" class="table w-100 table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode PT</th>
                                <th>Nama PT</th>
                                <th>Kode Prodi</th>
                                <th>Nama Program Studi</th>
                                <th>Jenjang</th>
                                <th>Status</th>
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
        // Handle Filter
        $('#filterStatus').on('change', function() {
            table.ajax.reload();
        });

        $('#resetFilter').on('click', function() {
            $('#filterStatus').val('');
            table.ajax.reload();
        });

        var table = $('#tableAllProdi').DataTable({
            responsive: true,
            autoWidth: false, // Mematikan paksa lebar otomatis agar responsif jalan
            ajax: {
                url: '{{ route("campus.showallprodi") }}',
                dataSrc: 'data',
                data: function(d) {
                    d.status = $('#filterStatus').val();
                }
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
                    // Script Swal Sync Anda...
                    $.get(`/campus/getallprodi`, function(res) {
                        table.ajax.reload();
                    });
                }
            }],
            columns: [{
                    data: null,
                    width: '50px',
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
                    data: 'kode_program_studi'
                },
                {
                    data: 'nama_program_studi'
                },
                {
                    data: 'nama_jenjang_pendidikan'
                },
                {
                    data: 'status',
                    render: function(data) {
                        let color = data === 'A' ? 'success' : 'danger';
                        return `<span class="badge bg-${color}">${data}</span>`;
                    }
                },
            ],
            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
        });

        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print, .buttons-reload, .buttons-tambah")
            .addClass("btn btn-primary me-1 mt-2 mb-2");
    });
</script>
@endpush
@endsection