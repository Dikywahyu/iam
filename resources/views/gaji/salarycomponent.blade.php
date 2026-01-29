@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        {{-- Header Breadcrumb --}}
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        {{-- Ganti Title --}}
                        <h4 class="fw-semibold mb-8">{{ $title ?? 'Manajemen Gaji' }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a class="text-muted text-decoration-none" href="#">System</a>
                                </li>
                                <li class="breadcrumb-item" aria-current="page">Gaji</li>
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

    {{-- Main Table --}}
    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    {{-- Ganti ID dan Header Tabel --}}
                    <table id="dataGaji" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>name</th>
                                <th>type</th>
                                <th>is_taxable</th>
                                <th>calculation_type</th>
                                <th>variabel</th>
                                <th>formula</th>
                                <th>is_fixed</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH/EDIT FEEDER --}}
<div class="modal fade" id="GajiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            {{-- Ganti ID Form --}}
            <form id="salaryComponentForm">
                @csrf
                {{-- ID untuk Edit. Akan berisi hashid --}}
                <input type="hidden" name="id" id="component_hashid">
                <div class="modal-header">
                    <h5 class="modal-title" id="komponenModalTitle">Form Komponen Gaji</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="overflow-y: auto; max-height: 75vh;">

                    {{-- 1. Nama Komponen --}}
                    <div class="mb-3">
                        <label for="component_name" class="form-label">Nama Komponen</label>
                        <input type="text" name="name" id="component_name" class="form-control" required>
                    </div>

                    {{-- 2. Tipe (Tunjangan / Potongan) --}}
                    <div class="mb-3">
                        <label for="component_type" class="form-label">Tipe</label>
                        <select name="type" id="component_type" class="form-select" required>
                            <option value="">Pilih Tipe</option>
                            <option value="Tunjangan">Tunjangan</option>
                            <option value="Potongan">Potongan</option>
                        </select>
                    </div>

                    {{-- 3. Status Kena Pajak (is_taxable) --}}
                    <div class="mb-3">
                        <label for="component_is_taxable" class="form-label">Kena Pajak (PPh 21)?</label>
                        <select name="is_taxable" id="component_is_taxable" class="form-select" required>
                            <option value="1">Ya (Kena Pajak)</option>
                            <option value="0">Tidak (Tidak Kena Pajak)</option>
                        </select>
                    </div>

                    {{-- 4. Jenis Perhitungan (calculation_type) --}}
                    <div class="mb-3">
                        <label for="component_calc_type" class="form-label">Jenis Perhitungan</label>
                        <select name="calculation_type" id="component_calc_type" class="form-select" required>
                            <option value="Fixed">Nilai Tetap (Fixed)</option>
                            <option value="Percentage">Persentase</option>
                            <option value="Formula">Formula Kustom</option>
                        </select>
                    </div>

                    {{-- 5. Formula Kustom (Hanya muncul jika calculation_type = Formula) --}}
                    <div class="mb-3" id="variabel_field" style="display:none;">
                        <label for="component_variabel" class="form-label">VariabelField (Contoh: SKS_AJR)</label>
                        <textarea name="variabel" id="component_variabel" class="form-control" rows="3"></textarea>
                        <small class="form-text text-muted">Gunakan variabel sistem yang telah didefinisikan (misal: BASE_SALARY).</small>
                    </div>
                    
                    <div class="mb-3" id="formula_field" style="display:none;">
                        <label for="component_formula" class="form-label">Formula (Contoh: SKS_AJR * 0.05)</label>
                        <textarea name="formula" id="component_formula" class="form-control" rows="3"></textarea>
                        <small class="form-text text-muted">Gunakan variabel sistem yang telah didefinisikan (misal: BASE_SALARY).</small>
                    </div>

                    {{-- 6. is_fixed --}}
                    <div class="mb-3">
                        <label for="component_is_fixed" class="form-label">Status Nilai</label>
                        <select name="is_fixed" id="component_is_fixed" class="form-select" required>
                            <option value="1">Tetap (Gaji Pokok, Tunjangan Tetap)</option>
                            <option value="0">Variabel (Lembur, Bonus)</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- MODAL HANYA UNTUK ROLE PERMISSION DIHAPUS karena tidak relevan dengan Gaji --}}


@push('scripts')
<script>
    const API_URL = '{{ url("gaji/salary-components") }}';
    const CSRF_TOKEN = '{{ csrf_token() }}';

    $(document).ready(function() {

        const calcTypeSelect = $('#component_calc_type');
        const formulaField = $('#formula_field');
        const variabelField = $('#variabel_field');
        const componentModal = $('#GajiModal'); // Asumsi modal Komponen Gaji adalah #GajiModal

        // Fungsi untuk mengaktifkan/menonaktifkan field Formula
        function toggleFormulaField() {
            if (calcTypeSelect.val() === 'Formula') {
                formulaField.slideDown(200); // Tampilkan dengan animasi
                variabelField.slideDown(200); // Tampilkan dengan animasi
                $('#component_formula').prop('required', true); // Jadikan wajib diisi
                $('#component_variabel').prop('required', true); // Jadikan wajib diisi
            } else {
                formulaField.slideUp(200); // Sembunyikan dengan animasi
                variabelField.slideUp(200); // Sembunyikan dengan animasi
                $('#component_formula').prop('required', false); // Tidak wajib diisi
                $('#component_variabel').prop('required', false); // Tidak wajib diisi
            }
        }

        // 1. Tangani Event 'change' pada dropdown Jenis Perhitungan
        calcTypeSelect.on('change', toggleFormulaField);

        // 2. Tangani saat modal dibuka untuk memastikan status field sudah benar (penting untuk Edit)
        // Jika data edit memiliki calculation_type = 'Formula', field harus muncul.
        componentModal.on('shown.bs.modal', function() {
            // Panggil fungsi saat modal selesai muncul
            toggleFormulaField();
        });

        // 3. Panggil sekali saat DOM Ready untuk menangani nilai default/reload browser
        toggleFormulaField();

        // --- INISIASI DATATABLES ---
        var table = $('#dataGaji').DataTable({
            responsive: true,
            processing: true,
            serverSide: false, // Gunakan serverSide: true jika data sangat besar
            ajax: {
                // Mengambil data dari method index yang mengembalikan JSON
                url: API_URL,
                dataSrc: '', // Karena controller mengembalikan {success: true, data: [...]}
            },
            buttons: [
                // ... (Tombol Copy, CSV, dll.)
                {
                    className: 'buttons-reload',
                    text: 'Reload',
                    action: function() {
                        table.ajax.reload();
                    }
                },
                {
                    className: 'btn btn-success me-1 mt-2 mb-2', // Ganti class bawaan DT
                    text: '<i class="ti ti-plus me-1"></i> Tambah Data',
                    action: function() {
                        $('#salaryComponentForm')[0].reset();
                        $('#component_hashid').val('');
                        $('#component_name').val('');
                        $('#component_type').val('');
                        $('#component_is_taxable').val('');
                        $('#component_calc_type').val('');
                        $('#component_formula').val('');
                        $('#component_variabel').val('');
                        $('#component_is_fixed').val('');
                        $('#komponenModalTitle').text('Tambah Komponen Baru');
                        $("#GajiModal").modal('show');
                    }
                }
            ],
            columns: [
                // DATA DARI MODEL FEEDER
                {
                    data: 'nomor',
                    name: 'No'
                },
                {
                    data: 'name',
                    name: 'namea'
                },
                {
                    data: 'type',
                    name: 'typeel'
                },
                {
                    data: 'is_taxable',
                    name: 'is_taxable'
                },
                {
                    data: 'calculation_type',
                    name: 'calculation_type'
                },
                {
                    data: 'variabel',
                    name: 'variabel'
                },
                {
                    data: 'formula',
                    name: 'formula'
                },
                {
                    data: 'is_fixed',
                    name: 'is_fixed'
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return ` 
                            <button class="btn btn-sm btn-warning editGajiBtn" data-id="${row.hashid}">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger deleteGajiBtn" data-id="${row.hashid}">
                                Hapus
                            </button>
                        `;
                    },
                    orderable: false,
                    searchable: false
                }
            ],
            // ... (Konfigurasi Datatables lainnya)
            dom: "lBfrtip",
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
        });

        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print, .buttons-reload").addClass("btn btn-primary me-1 mt-2 mb-2");



        // --- LOGIC CRUD VIA AJAX ---

        // 1. OPEN MODAL EDIT
        $(document).on('click', '.editGajiBtn', function() {
            const hashid = $(this).data('id');
            // Ganti route '/roles' menjadi API_URL/{hashid}
            $.get(`${API_URL}/${hashid}`, function(res) {
                console.log(`${API_URL}/${hashid}`);
                console.log()
                $('#component_hashid').val(res.hashid);
                $('#component_name').val(res.name);
                $('#component_type').val(res.type);
                $('#component_is_taxable').val(res.is_taxable);
                $('#component_calc_type').val(res.calculation_type);
                $('#component_formula').val(res.formula);
                $('#component_variabel').val(res.variabel);
                $('#component_is_fixed').val(res.is_fixed);
                $('#komponenModalTitle').text('Edit Gaji: ' + res.name);

                // Set checkbox is_active
                $('#komponen_is_active').prop('checked', res.is_active);

                $('#GajiModal').modal('show');
            }).fail(function(xhr) {
                console.error("Error fetching data:", xhr);
            });
        });

        // 2. SIMPAN (INSERT/UPDATE)
        $('#salaryComponentForm').on('submit', function(e) {
            e.preventDefault();

            const hashid = $('#component_hashid').val();
            const url = hashid ? `${API_URL}/${hashid}` : API_URL;
            // Metode di AJAX harus POST, tapi kita tambahkan _method:PUT untuk Laravel
            const method = hashid ? 'POST' : 'POST';
            const data = $(this).serialize() + (hashid ? '&_method=PUT' : '');

            $.ajax({
                url: url,
                type: method,
                data: data,
                success: function(res) {
                    Swal.fire({
                        icon: "success",
                        title: res.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    $('#GajiModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    // Penanganan error validasi dari controller
                    const errors = xhr.responseJSON.errors || {
                        general: ["Terjadi kesalahan saat menyimpan data."]
                    };
                    let errorMessages = '';
                    for (const key in errors) {
                        errorMessages += errors[key].join(', ') + '<br>';
                    }
                    Swal.fire({
                        icon: "error",
                        title: "Validasi Gagal",
                        html: errorMessages,
                    });
                }
            });
        });

        // 3. HAPUS DATA
        $(document).on('click', '.deleteGajiBtn', function() {
            const hashid = $(this).data('id');
            Swal.fire({
                title: "Anda Yakin?",
                text: "Data komponen ini akan dihapus permanen!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${API_URL}/${hashid}`,
                        type: 'POST',
                        data: {
                            _token: CSRF_TOKEN,
                            _method: 'DELETE' // Metode yang sebenarnya
                        },
                        success: function(res) {
                            Swal.fire("Dihapus!", res.message, "success");
                            table.ajax.reload();
                        },
                        error: function(res) {
                            console.log(res);
                            Swal.fire("Gagal!", "Gagal menghapus data komponen.", "error");
                        }
                    });
                }
            });
        });
    });
</script>
@endpush

@endsection