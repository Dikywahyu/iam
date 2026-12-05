@extends('layouts.app')

@section('title', 'Komponen Gaji')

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
                    <h4 class="fw-semibold mb-8">Manajemen Komponen Gaji</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">Kepegawaian</li>
                            <li class="breadcrumb-item active" aria-current="page">Komponen Gaji</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>

    <!-- Widget Info Komponen -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%);">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-primary">Total Komponen</span>
                        <div class="p-2 bg-primary-subtle rounded-circle text-primary"><i class="ti ti-box fs-5"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0 text-primary" id="widget-total">0</h2>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-success">Tunjangan</span>
                        <div class="p-2 bg-success-subtle rounded-circle text-success"><i class="ti ti-arrow-up fs-5"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0 text-success" id="widget-tunjangan">0</h2>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%);">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-danger">Potongan</span>
                        <div class="p-2 bg-danger-subtle rounded-circle text-danger"><i class="ti ti-arrow-down fs-5"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0 text-danger" id="widget-potongan">0</h2>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%);">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase fs-2 fw-bold text-warning">Tipe Formula</span>
                        <div class="p-2 bg-warning-subtle rounded-circle text-warning"><i class="ti ti-calculator fs-5"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0 text-warning" id="widget-formula">0</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h4 class="card-title mb-0">Daftar Komponen Gaji</h4>
                <div class="d-flex align-items-center gap-2">
                    <button id="btn-add" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-plus fs-4"></i> <span>Tambah Komponen</span>
                    </button>
                    <button id="btn-reload" class="btn btn-primary btn-light-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="komponen_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Komponen</th>
                            <th>Tipe</th>
                            <th>Kena Pajak</th>
                            <th>Metode Kalkulasi</th>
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
<div class="modal fade" id="modal-komponen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-komponen">
            @csrf
            <input type="hidden" name="id" id="input_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">Tambah Komponen Gaji</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kode Komponen</label>
                            <input type="text" class="form-control" name="kode" id="input_kode" required placeholder="Contoh: TNJ_SKS">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Komponen</label>
                            <input type="text" class="form-control" name="nama" id="input_nama" required placeholder="Contoh: Honor SKS Mengajar">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tipe Komponen</label>
                            <select class="form-select" name="type" id="input_type" required>
                                <option value="tunjangan">Tunjangan</option>
                                <option value="potongan">Potongan</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Metode Kalkulasi</label>
                            <select class="form-select" name="calculation_type" id="input_calculation_type" required>
                                <option value="fix">Fix (Nominal Tetap)</option>
                                <option value="formula">Formula (Dinamis / SKS)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="is_taxable" id="input_is_taxable" value="1">
                        <label class="form-check-label fw-semibold" for="input_is_taxable">Apakah Terkena Pajak?</label>
                    </div>

                    <!-- Wrapper khusus untuk Builder Formula Standar -->
                    <div class="mb-3 p-3 border rounded bg-light" id="wrapper-formula" style="display: none;">
                        <h6 class="fw-semibold text-primary mb-3">Builder Formula Standar (Pengali Bersyarat)</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-semibold">Variabel Input</label>
                                <input type="text" class="form-control form-control-sm bg-white fw-semibold" id="builder_variable" readonly placeholder="Otomatis mengikuti Kode Komponen">
                                <small class="text-muted" style="font-size: 0.7em;">Otomatis disamakan dengan Kode Komponen.</small>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-semibold">Sumber Base Rate / Nominal</label>
                                <input type="text" class="form-control form-control-sm" id="builder_base_rate" value="amount" placeholder="Contoh: 500000">
                                <small class="text-muted" style="font-size: 0.7em;">Ketik nominal (cth: 500000) atau biarkan "amount".</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-semibold">Batas Normal (Limit)</label>
                                <input type="number" class="form-control form-control-sm" id="builder_limit" value="12" placeholder="Contoh: 12">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-semibold">Tarif Kelebihan (Excess Rate)</label>
                                <input type="number" class="form-control form-control-sm" id="builder_excess_rate" value="35000" placeholder="Contoh: 35000">
                            </div>
                        </div>

                        <!-- Textarea JSON tersembunyi/otomatis terisi dari builder di atas -->
                        <div class="mt-3">
                            <label class="form-label small fw-semibold text-muted">Hasil JSON Formula (Otomatis):</label>
                            <textarea class="form-control font-monospace form-control-sm bg-white" name="formula" id="input_formula" rows="4" readonly></textarea>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Komponen</button>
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
        
        // Fungsi untuk mengupdate widget statistik komponen
        function updateWidgets(data) {
            if (!data) return;
            $('#widget-total').text(data.length);
            
            let tunjanganCount = data.filter(d => d.type === 'tunjangan').length;
            let potonganCount = data.filter(d => d.type === 'potongan').length;
            let formulaCount = data.filter(d => d.calculation_type === 'formula').length;
            
            $('#widget-tunjangan').text(tunjanganCount);
            $('#widget-potongan').text(potonganCount);
            $('#widget-formula').text(formulaCount);
        }

        function updateJsonFormula() {
            // Samakan nilai variabel dengan Kode Komponen (uppercase)
            let kodeKomponen = ($('#input_kode').val() || '').trim().toUpperCase();
            $('#builder_variable').val(kodeKomponen);

            // Cek apakah base rate diisi angka atau teks "amount"
            let baseRateInput = ($('#builder_base_rate').val() || 'amount').trim();
            let parsedBaseRate = isNaN(baseRateInput) || baseRateInput === '' ? baseRateInput : parseFloat(baseRateInput);

            let formulaObj = {
                "type": "cond_multiplier",
                "base_rate": parsedBaseRate,
                "variable": kodeKomponen,
                "limit": parseInt($('#builder_limit').val()) || 0,
                "excess_rate": parseInt($('#builder_excess_rate').val()) || 0
            };
            $('#input_formula').val(JSON.stringify(formulaObj, null, 2));
        }
        
        // Trigger update JSON saat input builder berubah
        $('#input_kode, #builder_base_rate, #builder_limit, #builder_excess_rate').on('input change', function() {
            if ($('#input_calculation_type').val() === 'formula') {
                updateJsonFormula();
            } else {
                $('#builder_variable').val(($('#input_kode').val() || '').trim().toUpperCase());
            }
        });

        // Tampilkan/Sembunyikan builder berdasarkan jenis kalkulasi
        $('#input_calculation_type').change(function() {
            if ($(this).val() === 'formula') {
                $('#wrapper-formula').slideDown();
                updateJsonFormula(); // Generate awal
            } else {
                $('#wrapper-formula').slideUp();
                $('#input_formula').val('');
            }
        });
        
        var table = $('#komponen_table').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: "{{ route('kepegawaian.komponen_gaji.data') }}",
                dataSrc: function (json) {
                    updateWidgets(json.data); // Update Widget dengan data yang didapat dari tabel
                    return json.data;
                }
            },
            columns: [
                { data: null, render: (data, type, row, meta) => meta.row + 1, className: 'text-center' },
                { data: 'kode', render: val => `<code>${val}</code>` },
                { data: 'nama', render: val => `<h6 class="fw-semibold mb-0">${val}</h6>` },
                { data: 'type', render: val => val === 'tunjangan' ? '<span class="badge bg-success-subtle text-success">Tunjangan</span>' : '<span class="badge bg-danger-subtle text-danger">Potongan</span>' },
                { data: 'is_taxable', render: val => val ? '<span class="badge bg-primary-subtle text-primary">Ya</span>' : '<span class="badge bg-secondary-subtle text-secondary">Tidak</span>' },
                { data: 'calculation_type', render: val => val.toUpperCase() },
                {
                    data: null,
                    orderable: false,
                    render: function(data) {
                        let formulaStr = data.formula ? (typeof data.formula === 'string' ? data.formula : JSON.stringify(data.formula)) : '';
                        return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><button class="dropdown-item btn-edit" data-id="${data.id}" data-kode="${data.kode}" data-nama="${data.nama}" data-type="${data.type}" data-is_taxable="${data.is_taxable}" data-calculation_type="${data.calculation_type}" data-formula='${formulaStr}'><i class="ti ti-edit fs-4 me-2"></i> Edit</button></li>
                                <li><button class="dropdown-item text-danger btn-delete" data-id="${data.id}"><i class="ti ti-trash fs-4 me-2"></i> Hapus</button></li>
                            </ul>
                        </div>`;
                    }
                }
            ]
        });

        $('#btn-add').click(function() {
            $('#form-komponen')[0].reset();
            $('#input_id').val('');
            $('#builder_variable').val('');
            $('#builder_base_rate').val('amount');
            $('#wrapper-formula').hide();
            $('#modal-title').text('Tambah Komponen Gaji');
            $('#modal-komponen').modal('show');
        });

        $(document).on('click', '.btn-edit', function() {
            let btn = $(this);
            let kode = btn.data('kode');
            let formulaData = btn.data('formula');

            if (typeof formulaData === 'string' && formulaData !== '') {
                try { formulaData = JSON.parse(formulaData); } catch (e) { formulaData = null; }
            }

            $('#input_id').val(btn.data('id'));
            $('#input_kode').val(kode);
            $('#input_nama').val(btn.data('nama'));
            $('#input_type').val(btn.data('type'));
            $('#input_is_taxable').prop('checked', btn.data('is_taxable') == 1);
            
            if (formulaData && Object.keys(formulaData).length > 0) {
                $('#builder_variable').val(kode);
                $('#builder_base_rate').val(formulaData.base_rate ?? 'amount');
                $('#builder_limit').val(formulaData.limit ?? 12);
                $('#builder_excess_rate').val(formulaData.excess_rate ?? 35000);
            } else {
                $('#builder_variable').val(kode);
                $('#builder_base_rate').val('amount');
                $('#builder_limit').val(12);
                $('#builder_excess_rate').val(35000);
            }

            $('#input_calculation_type').val(btn.data('calculation_type')).trigger('change');
            $('#modal-title').text('Edit Komponen Gaji');
            $('#modal-komponen').modal('show');
        });

        $('#form-komponen').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('kepegawaian.komponen_gaji.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $('#modal-komponen').modal('hide');
                    Swal.fire({ title: 'Berhasil!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan.', 'error');
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Hapus Komponen?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/kepegawaian/komponen-gaji/${id}`,
                        type: "DELETE",
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}" // Mencegah 419 Page Expired
                        },
                        success: function(res) {
                            Swal.fire({ title: 'Terhapus!', text: res.message, icon: 'success', timer: 2000, showConfirmButton: false });
                            table.ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus komponen.', 'error');
                        }
                    });
                }
            });
        });

        $('#btn-reload').click(() => table.ajax.reload(null, false));
    });
</script>
@endpush