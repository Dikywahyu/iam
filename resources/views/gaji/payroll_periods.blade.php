<!-- View: gaji.payroll_periods -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Daftar Periode Penggajian</h5>

                <button id="btn-add-period" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalPeriod">
                    <i class="ti ti-plus me-1"></i> Tambah Periode
                </button>

                <div class="table-responsive">
                    <table id="dataPeriods" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Periode</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Akhir</th>
                                <th>Status Aktif</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var table = $('#dataPeriods').DataTable({
            // ... (Konfigurasi DataTables)
            serverSide: true,
            ajax: {
                url: "{{ route('gaji.periods.index') }}",
                type: 'GET',
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'start_date',
                    name: 'start_date'
                },
                {
                    data: 'end_date',
                    name: 'end_date'
                },
                {
                    data: 'is_active',
                    name: 'is_active',
                    render: function(data) {
                        return data ?
                            '<span class="badge bg-success">Aktif</span>' :
                            '<span class="badge bg-danger">Selesai</span>';
                    }
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
            ],
            // ... (Tombol, LengthMenu, dll.)
        });

        // --- LOGIC CRUD (AJAX) ---
        // Implementasi Tambah, Edit, Hapus, Simpan AJAX untuk periode
    });
</script>
@endpush
@endsection