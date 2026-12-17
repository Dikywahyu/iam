@extends('layouts.app')

@section('title', 'Input Gaji Periode')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Input Komponen Gaji Karyawan</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">Kepegawaian</li>
                            <li class="breadcrumb-item active" aria-current="page">Input Gaji Periode</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER SECTION -->
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="fw-semibold mb-3">Filter Data Input Gaji</h5>
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter Periode Gaji</label>
                    <select class="form-select filter-dropdown" id="filter_periode_id">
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
                <h4 class="card-title mb-0">Daftar Input Variabel / Komponen</h4>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button id="btn-destroy-periode" class="btn btn-outline-danger d-flex align-items-center gap-2">
                        <i class="ti ti-trash-x fs-4"></i> <span>Hapus Massal Periode</span>
                    </button>
                    <button id="btn-copy" class="btn btn-warning d-flex align-items-center gap-2 text-white">
                        <i class="ti ti-copy fs-4"></i> <span>Copy Periode Lain</span>
                    </button>
                    <button id="btn-import" class="btn btn-success d-flex align-items-center gap-2">
                        <i class="ti ti-file-spreadsheet fs-4"></i> <span>Import Excel</span>
                    </button>
                    <button id="btn-add" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-plus fs-4"></i> <span>Input Gaji</span>
                    </button>
                    <button id="btn-reload" class="btn btn-primary btn-light-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="input_gaji_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Periode</th>
                            <th>Karyawan</th>
                            <th>Komponen Gaji</th>
                            <th>Nilai Variabel / Nominal</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modal-input-gaji" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-input-gaji">
            @csrf
            <input type="hidden" name="id" id="input_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">Input Komponen Gaji Karyawan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Periode Gaji</label>
                        <select class="form-select" name="periode_gaji_id" id="input_periode_gaji_id" required>
                            <option value="">Pilih Periode...</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Karyawan</label>
                        <select class="form-select select2-karyawan" name="karyawan_id" id="input_karyawan_id" style="width: 100%;" required>
                            <option value="">Pilih Karyawan...</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Komponen Gaji</label>
                        <select class="form-select" name="komponen_gaji_id" id="input_komponen_gaji_id" required>
                            <option value="">Pilih Komponen...</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nilai Variabel / Nominal</label>
                        <input type="number" step="0.01" class="form-control" name="nilai_variabel" id="input_nilai_variabel" required placeholder="Contoh: 14 (untuk SKS) atau 500000 (untuk fix)">
                        <small class="text-muted">Isi jumlah SKS jika komponen berbasis formula SKS, atau masukkan nominal jika sifatnya fix/custom.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Copy Periode -->
<div class="modal fade" id="modal-copy" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-copy">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Copy Data Gaji Antar Periode</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Dari Periode Sumber</label>
                        <select class="form-select periode-dropdown" name="periode_sumber_id" required>
                            <option value="">Pilih Periode Sumber...</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ke Periode Target</label>
                        <select class="form-select periode-dropdown" name="periode_target_id" required>
                            <option value="">Pilih Periode Target...</option>
                        </select>
                        <small class="text-muted">Semua variabel input pada periode sumber akan disalin ke periode target.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-white" id="btn-submit-copy">Proses Copy</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="modal-import" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-import" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Import Data Gaji via Excel / CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Target Periode Gaji</label>
                        <select class="form-select periode-dropdown" name="periode_gaji_id" required>
                            <option value="">Pilih Periode...</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">File Excel / CSV</label>
                        <input type="file" class="form-control" name="file_excel" accept=".csv, .xlsx, .xls" required>
                        <small class="text-muted">Format kolom: <code>[NIPY / User ID]</code>, <code>[Kode Komponen]</code>, <code>[Nilai Variabel]</code></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" id="btn-submit-import">Upload & Import</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Hapus Massal Berdasarkan Periode -->
<div class="modal fade" id="modal-destroy-periode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="form-destroy-periode">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger-subtle">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="ti ti-alert-triangle me-1"></i> Hapus Massal Input Gaji Periode
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Pilih Periode Gaji yang Akan Dihapus</label>
                        <select class="form-select periode-dropdown" name="periode_gaji_id" id="destroy_periode_gaji_id" required>
                            <option value="">Pilih Periode...</option>
                        </select>
                        <small class="text-muted d-block mt-1">Seluruh data input komponen gaji karyawan pada periode ini akan dihapus permanen.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-semibold" id="btn-submit-destroy-periode">
                        Hapus Semua Data Periode Ini
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#input_karyawan_id').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-input-gaji') });
        $('.select2-filter').select2({ theme: 'bootstrap-5', placeholder: "-- Semua Karyawan --", allowClear: true });
        
        // Trigger Tombol Modal Copy
        $('#btn-copy').click(function() {
            $('#form-copy')[0].reset();
            $('#modal-copy').modal('show');
        });
    
        // Trigger Tombol Modal Import
        $('#btn-import').click(function() {
            $('#form-import')[0].reset();
            $('#modal-import').modal('show');
        });
    
        // Submit Form Copy Periode
        $('#form-copy').submit(function(e) {
            e.preventDefault();
            let btn = $('#btn-submit-copy');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyalin...');
    
            $.ajax({
                url: "{{ route('kepegawaian.gaji_karyawan_periode.copy') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $('#modal-copy').modal('hide');
                    btn.prop('disabled', false).html('Proses Copy');
                    Swal.fire({ title: 'Berhasil!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('Proses Copy');
                    Swal.fire('Gagal', xhr.responseJSON.message || 'Terjadi kesalahan.', 'error');
                }
            });
        });
    
        // Submit Form Import Excel
        $('#form-import').submit(function(e) {
            e.preventDefault();
            let btn = $('#btn-submit-import');
            let formData = new FormData(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Mengunggah...');
    
            $.ajax({
                url: "{{ route('kepegawaian.gaji_karyawan_periode.import') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {
                    $('#modal-import').modal('hide');
                    btn.prop('disabled', false).html('Upload & Import');
                    Swal.fire({ title: 'Berhasil!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('Upload & Import');
                    Swal.fire('Gagal', xhr.responseJSON.message || 'Terjadi kesalahan.', 'error');
                }
            });
        });

        // Inisialisasi DataTables dengan parameter filter
        var table = $('#input_gaji_table').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: "{{ route('kepegawaian.gaji_karyawan_periode.data') }}",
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
                    render: data => {
                        if(data.karyawan) {
                            return `<h6 class="fw-semibold mb-0">${data.karyawan.first_name} ${data.karyawan.last_name || ''}</h6>`;
                        }
                        return '-';
                    } 
                },
                { data: 'komponen_gaji.nama', render: val => val || '-' },
                { data: 'nilai_variabel', render: val => val ? parseFloat(val).toLocaleString('id-ID') : '0' },
                {
                    data: null,
                    orderable: false,
                    render: function(data) {
                        return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><button class="dropdown-item btn-edit" data-id="${data.id}" data-periode_gaji_id="${data.periode_gaji_id}" data-karyawan_id="${data.karyawan_id}" data-komponen_gaji_id="${data.komponen_gaji_id}" data-nilai_variabel="${data.nilai_variabel}"><i class="ti ti-edit fs-4 me-2"></i> Edit</button></li>
                                <li><button class="dropdown-item text-danger btn-delete" data-id="${data.id}"><i class="ti ti-trash fs-4 me-2"></i> Hapus</button></li>
                            </ul>
                        </div>`;
                    }
                }
            ]
        });

        // Load opsi untuk select filter & modal form
        function loadDropdowns() {
            $.get("{{ route('kepegawaian.periode_gaji.data') }}", function(res) {
                // Buat opsi default
                let optModal = '<option value="">Pilih Periode...</option>';
                let optFilter = '<option value="">-- Semua Periode --</option>';
                
                // Looping data periode dari server
                (res.data || []).forEach(p => {
                    optModal += `<option value="${p.id}">${p.nama}</option>`;
                    optFilter += `<option value="${p.id}">${p.nama}</option>`;
                });
        
                // Masukkan opsi ke semua elemen yang menggunakan class 'periode-dropdown' 
                // (Mencakup modal Copy Periode, modal Import, dll)
                $('.periode-dropdown').html(optModal);
                
                // Khusus untuk filter di atas tabel
                $('#filter_periode_id').html(optFilter);
                
                // Khusus untuk modal input satuan reguler
                $('#input_periode_gaji_id').html(optModal);
            });
            
            $.get("{{ route('kepegawaian.periode_gaji.data') }}", function(res) {
                let optModal = '<option value="">Pilih Periode...</option>';
                let optFilter = '<option value="">-- Semua Periode --</option>';
                (res.data || []).forEach(p => {
                    optModal += `<option value="${p.id}">${p.nama}</option>`;
                    optFilter += `<option value="${p.id}">${p.nama}</option>`;
                });
                $('#input_periode_gaji_id').html(optModal);
                $('#filter_periode_id').html(optFilter);
            });

            $.get("{{ route('kepegawaian.komponen_gaji.data') }}", function(res) {
                let opt = '<option value="">Pilih Komponen...</option>';
                (res.data || []).forEach(k => opt += `<option value="${k.id}">${k.nama} (${k.type})</option>`);
                $('#input_komponen_gaji_id').html(opt);
            });

            $.get("{{ route('kepegawaian.karyawan.data') }}", function(res) {
                let optModal = '<option value="">Pilih Karyawan...</option>';
                let optFilter = '<option value="">-- Semua Karyawan --</option>';
                (res.data || []).forEach(kry => {
                    let namaLengkap = `${kry.first_name} ${kry.last_name || ''}`;
                    optModal += `<option value="${kry.id}">${namaLengkap}</option>`;
                    optFilter += `<option value="${kry.id}">${namaLengkap}</option>`;
                });
                $('#input_karyawan_id').html(optModal).trigger('change');
                $('#filter_karyawan_id').html(optFilter).trigger('change');
            });
        }

        loadDropdowns();

        // Aksi tombol Filter
        $('#btn-filter').click(function() {
            table.ajax.reload();
        });

        // Aksi tombol Reset Filter
        $('#btn-reset').click(function() {
            $('#filter_periode_id').val('');
            $('#filter_karyawan_id').val(null).trigger('change');
            table.ajax.reload();
        });

        $('#btn-add').click(function() {
            $('#form-input-gaji')[0].reset();
            $('#input_id').val('');
            $('#input_karyawan_id').val(null).trigger('change');
            $('#modal-title').text('Input Komponen Gaji Karyawan');
            $('#modal-input-gaji').modal('show');
        });

        $(document).on('click', '.btn-edit', function() {
            let btn = $(this);
            $('#input_id').val(btn.data('id'));
            $('#input_periode_gaji_id').val(btn.data('periode_gaji_id'));
            $('#input_karyawan_id').val(btn.data('karyawan_id')).trigger('change');
            $('#input_komponen_gaji_id').val(btn.data('komponen_gaji_id'));
            $('#input_nilai_variabel').val(btn.data('nilai_variabel'));

            $('#modal-title').text('Edit Input Gaji');
            $('#modal-input-gaji').modal('show');
        });

        $('#form-input-gaji').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('kepegawaian.gaji_karyawan_periode.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $('#modal-input-gaji').modal('hide');
                    Swal.fire({ title: 'Berhasil!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    Swal.fire('Gagal', xhr.responseJSON.message || 'Terjadi kesalahan.', 'error');
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Hapus Data?',
                text: "Data input komponen ini akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/kepegawaian/gaji-karyawan-periode/${id}`,
                        type: "DELETE",
                        data: { "_token": "{{ csrf_token() }}" },
                        success: function(res) {
                            Swal.fire({ title: 'Terhapus!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                            table.ajax.reload(null, false);
                        }
                    });
                }
            });
        });

        $('#btn-reload').click(() => table.ajax.reload(null, false));

        // Hapus Massal Berdasarkan Periode
        $('#btn-destroy-periode').click(function() {
            $('#form-destroy-periode')[0].reset();
            let currentFilterPeriode = $('#filter_periode_id').val();
            if (currentFilterPeriode) {
                $('#destroy_periode_gaji_id').val(currentFilterPeriode);
            }
            $('#modal-destroy-periode').modal('show');
        });

        $('#form-destroy-periode').submit(function(e) {
            e.preventDefault();
            let periodeName = $('#destroy_periode_gaji_id option:selected').text().trim();
            Swal.fire({
                title: `Hapus Input Gaji Periode "${periodeName}"?`,
                text: 'Seluruh input komponen gaji karyawan pada periode ini akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus Massal',
                cancelButtonText: 'Batal'
            }).then(res => {
                if (!res.isConfirmed) return;
                let btn = $('#btn-submit-destroy-periode');
                btn.prop('disabled', true).text('Menghapus...');

                $.post("{{ route('kepegawaian.gaji_karyawan_periode.destroy_periode') }}", $(this).serialize())
                    .done(resp => {
                        $('#modal-destroy-periode').modal('hide');
                        table.ajax.reload(null, false);
                        Swal.fire('Berhasil!', resp.message, 'success');
                    })
                    .fail(xhr => {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus data periode.', 'error');
                    })
                    .always(() => {
                        btn.prop('disabled', false).text('Hapus Semua Data Periode Ini');
                    });
            });
        });
    });
</script>
@endpush