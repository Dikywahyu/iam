@extends('layouts.app')

@section('title', 'Rekap & Slip Gaji')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" />
<style>
    .hover-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.1) !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Rekapitulasi & Slip Gaji</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">Kepegawaian</li>
                            <li class="breadcrumb-item active" aria-current="page">Rekap Gaji</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>
    
    <!-- WIDGET RINGKASAN ANGGARAN GAJI -->
    <div class="row" id="widget-statistik">
        <!-- Card 1: Total Pegawai -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden hover-card" style="background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%); transition: all 0.3s ease;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase fs-2 fw-bold text-primary tracking-wide">Pegawai</span>
                        <div class="p-2 bg-primary-subtle rounded-circle text-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="ti ti-users fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1 text-primary" id="stat-pegawai">0</h3>
                    <span class="text-muted fs-2">Total Pegawai Diverifikasi</span>
                </div>
            </div>
        </div>
    
        <!-- Card 2: Total Bruto -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden hover-card" style="background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%); transition: all 0.3s ease;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase fs-2 fw-bold text-success tracking-wide">Bruto</span>
                        <div class="p-2 bg-success-subtle rounded-circle text-success d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="ti ti-wallet fs-5"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-1 text-success" id="stat-tunjangan">Rp 0</h4>
                    <span class="text-muted fs-2">Total Pendapatan Kotor</span>
                </div>
            </div>
        </div>
    
        <!-- Card 3: Total Potongan -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden hover-card" style="background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%); transition: all 0.3s ease;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase fs-2 fw-bold text-danger tracking-wide">Potongan</span>
                        <div class="p-2 bg-danger-subtle rounded-circle text-danger d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="ti ti-receipt-tax fs-5"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-1 text-danger" id="stat-potongan">Rp 0</h4>
                    <span class="text-muted fs-2">Total Seluruh Potongan</span>
                </div>
            </div>
        </div>
    
        <!-- Card 4: Gaji Bersih (THP) -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden hover-card" style="background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%); transition: all 0.3s ease;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-uppercase fs-2 fw-bold text-warning-emphasis tracking-wide">Take Home Pay</span>
                        <div class="p-2 bg-warning-subtle rounded-circle text-warning-emphasis d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="ti ti-cash-banknote fs-5"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-1 text-dark" id="stat-bersih">Rp 0</h4>
                    <span class="text-muted fs-2">Total Gaji Bersih Dibayar</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER SECTION -->
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="fw-semibold mb-3">Filter Rekapitulasi Gaji</h5>
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter Periode Gaji</label>
                    <select class="form-select" id="filter_periode_id">
                        <option value="">-- Semua Periode --</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Filter Karyawan</label>
                    <select class="form-select select2-filter" id="filter_karyawan_id" style="width: 100%;">
                        <option value="">-- Semua Karyawan --</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="button" id="btn-filter" class="btn btn-primary w-100">
                        <i class="ti ti-search fs-4 me-1"></i> Terapkan
                    </button>
                    <button type="button" id="btn-reset" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="ti ti-refresh fs-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h4 class="card-title mb-0">Daftar Rekap Gaji Karyawan</h4>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button id="btn-export-excel" class="btn btn-outline-success d-flex align-items-center gap-2">
                        <i class="ti ti-file-spreadsheet fs-4"></i> <span>Export Excel</span>
                    </button>
                    <button id="btn-generate" class="btn btn-success d-flex align-items-center gap-2">
                        <i class="ti ti-calculator fs-4"></i> <span>Generate Rekap Gaji</span>
                    </button>
                    <button id="btn-reload" class="btn btn-primary btn-light-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="rekap_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Periode</th>
                            <th>Karyawan</th>
                            <th>Total Tunjangan</th>
                            <th>Total Potongan</th>
                            <th>Gaji Bersih (THP)</th>
                            <th>Status</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Generate Rekap -->
<div class="modal fade" id="modal-generate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-generate">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Generate Rekap Gaji Periode</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Periode Gaji</label>
                        <select class="form-select periode-dropdown" name="periode_gaji_id" required>
                            <option value="">Pilih Periode...</option>
                        </select>
                        <small class="text-muted">Sistem akan melakukan kalkulasi otomatis berdasarkan input variabel karyawan pada periode tersebut.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" id="btn-submit-generate">Proses Kalkulasi</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Library SheetJS (XLSX) untuk Export Excel murni (.xlsx) -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2-filter').select2({ theme: 'bootstrap-5', placeholder: "-- Semua Karyawan --", allowClear: true });

        // Inisialisasi DataTables dengan parameter filter
        var table = $('#rekap_table').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: "{{ route('kepegawaian.rekap_gaji.data') }}",
                data: function(d) {
                    d.periode_gaji_id = $('#filter_periode_id').val();
                    d.karyawan_id = $('#filter_karyawan_id').val();
                },
                dataSrc: 'data'
            },
            columns: [
                { data: null, render: (data, type, row, meta) => meta.row + 1, className: 'text-center' },
                { data: 'periode_gaji.nama', render: val => val || '-' },
                { 
                    data: null, 
                    render: data => data.karyawan ? `<h6 class="fw-semibold mb-0">${data.karyawan.first_name} ${data.karyawan.last_name || ''}</h6>` : '-' 
                },
                { data: 'total_tunjangan', render: val => 'Rp ' + parseFloat(val || 0).toLocaleString('id-ID') },
                { data: 'total_potongan', render: val => 'Rp ' + parseFloat(val || 0).toLocaleString('id-ID') },
                { data: 'gaji_bersih', render: val => '<strong class="text-primary">Rp ' + parseFloat(val || 0).toLocaleString('id-ID') + '</strong>' },
                { 
                    data: 'status_pembayaran', 
                    render: val => val === 'paid' ? '<span class="badge bg-success-subtle text-success">Paid</span>' : '<span class="badge bg-warning-subtle text-warning">Pending</span>' 
                },
                {
                    data: null,
                    orderable: false,
                    render: function(data) {
                        return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/kepegawaian/rekap-gaji/${data.hash_id}/slip" target="_blank"><i class="ti ti-file-text fs-4 me-2"></i> Cetak Slip Gaji</a></li>
                                <li><button class="dropdown-item text-danger btn-delete" data-id="${data.id}"><i class="ti ti-trash fs-4 me-2"></i> Hapus Rekap</button></li>
                            </ul>
                        </div>`;
                    }
                }
            ]
        });

        // FITUR EXPORT EXCEL (.xlsx) OTOMATIS SESUAI FILTER & PENCARIAN TABEL
        $('#btn-export-excel').click(function() {
            // Mengambil seluruh baris yang sedang tampil/terfilter di DataTables (termasuk semua halaman pagination)
            let filteredRows = table.rows({ search: 'applied' }).data().toArray();

            if (filteredRows.length === 0) {
                Swal.fire('Data Kosong', 'Tidak ada data rekap gaji untuk di-export.', 'warning');
                return;
            }

            // Susun data dalam format array of objects agar header kolom rapi & angka bertipe numerik
            let excelData = filteredRows.map((item, idx) => {
                let namaKaryawan = item.karyawan 
                    ? `${item.karyawan.first_name} ${item.karyawan.last_name || ''}`.trim() 
                    : '-';
                let nipy = item.karyawan ? (item.karyawan.id_user || '-') : '-';
                let jabatan = item.karyawan ? (item.karyawan.jabatan || '-') : '-';

                return {
                    'No': idx + 1,
                    'Periode Gaji': item.periode_gaji ? item.periode_gaji.nama : '-',
                    'NIPY / ID User': nipy,
                    'Nama Karyawan': namaKaryawan,
                    'Jabatan': jabatan,
                    'Total Tunjangan (Bruto)': parseFloat(item.total_tunjangan || 0),
                    'Total Potongan': parseFloat(item.total_potongan || 0),
                    'Gaji Bersih (THP)': parseFloat(item.gaji_bersih || 0),
                    'Status Pembayaran': (item.status_pembayaran || 'pending').toUpperCase()
                };
            });

            // Buat Worksheet & Workbook Excel
            let ws = XLSX.utils.json_to_sheet(excelData);

            // Atur lebar kolom otomatis agar tidak terpotong saat dibuka di Excel
            ws['!cols'] = [
                { wch: 5 },  // No
                { wch: 25 }, // Periode
                { wch: 22 }, // NIPY
                { wch: 35 }, // Nama Karyawan
                { wch: 25 }, // Jabatan
                { wch: 22 }, // Total Tunjangan
                { wch: 20 }, // Total Potongan
                { wch: 22 }, // Gaji Bersih
                { wch: 18 }  // Status
            ];

            let wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Rekap Gaji");

            // Nama file dinamis sesuai periode yang dipilih
            let periodeText = $('#filter_periode_id').val() 
                ? $('#filter_periode_id option:selected').text().trim().replace(/[^a-zA-Z0-9]/g, '_') 
                : 'Semua_Periode';
            let fileName = `Rekap_Gaji_${periodeText}_${new Date().toISOString().slice(0,10)}.xlsx`;

            XLSX.writeFile(wb, fileName);
        });

        // Load opsi untuk select filter & modal
        function loadDropdowns() {
            $.get("{{ route('kepegawaian.periode_gaji.data') }}", function(res) {
                let optModal = '<option value="">Pilih Periode...</option>';
                let optFilter = '<option value="">-- Semua Periode --</option>';
                (res.data || []).forEach(p => {
                    optModal += `<option value="${p.id}">${p.nama}</option>`;
                    optFilter += `<option value="${p.id}">${p.nama}</option>`;
                });
                $('.periode-dropdown').html(optModal);
                $('#filter_periode_id').html(optFilter);
            });

            $.get("{{ route('kepegawaian.karyawan.data') }}", function(res) {
                let optFilter = '<option value="">-- Semua Karyawan --</option>';
                (res.data || []).forEach(kry => {
                    let namaLengkap = `${kry.first_name} ${kry.last_name || ''}`;
                    optFilter += `<option value="${kry.id}">${namaLengkap}</option>`;
                });
                $('#filter_karyawan_id').html(optFilter).trigger('change');
            });
        }

        loadDropdowns();

        // Fungsi untuk memuat data statistik widget
        function loadStatistik() {
            $.ajax({
                url: "{{ route('kepegawaian.rekap_gaji.statistik') }}",
                type: "GET",
                data: {
                    periode_gaji_id: $('#filter_periode_id').val(),
                    karyawan_id: $('#filter_karyawan_id').val()
                },
                success: function(res) {
                    if(res.status === 'success') {
                        let d = res.data;
                        $('#stat-pegawai').text(d.total_pegawai.toLocaleString('id-ID'));
                        $('#stat-tunjangan').text('Rp ' + Math.round(d.total_tunjangan).toLocaleString('id-ID'));
                        $('#stat-potongan').text('Rp ' + Math.round(d.total_potongan).toLocaleString('id-ID'));
                        $('#stat-bersih').text('Rp ' + Math.round(d.total_gaji_bersih).toLocaleString('id-ID'));
                    }
                }
            });
        }
    
        loadStatistik();
    
        $('#btn-filter').click(function() {
            table.ajax.reload();
            loadStatistik();
        });
    
        $('#btn-reset').click(function() {
            $('#filter_periode_id').val('');
            $('#filter_karyawan_id').val(null).trigger('change');
            table.ajax.reload();
            loadStatistik();
        });

        $('#btn-generate').click(function() {
            $('#modal-generate').modal('show');
        });

        $('#form-generate').submit(function(e) {
            e.preventDefault();
            let btn = $('#btn-submit-generate');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menghitung...');

            $.ajax({
                url: "{{ route('kepegawaian.rekap_gaji.generate') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $('#modal-generate').modal('hide');
                    btn.prop('disabled', false).html('Proses Kalkulasi');
                    Swal.fire({ title: 'Berhasil!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                    table.ajax.reload(null, false);
                    loadStatistik();
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('Proses Kalkulasi');
                    Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan.', 'error');
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Hapus Rekap?',
                text: "Data rekap dan rincian slip gaji ini akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/kepegawaian/rekap-gaji/${id}`,
                        type: "DELETE",
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            Swal.fire({ title: 'Terhapus!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                            table.ajax.reload(null, false);
                            loadStatistik();
                        }
                    });
                }
            });
        });

        $('#btn-reload').click(() => {
            table.ajax.reload(null, false);
            loadStatistik();
        });
    });
</script>
@endpush