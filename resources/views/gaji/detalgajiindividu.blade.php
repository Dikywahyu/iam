<!-- View: gaji.employee -->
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
                <div class="row mb-3">

                    <div class="col-md-3">
                        <label>Periode</label>
                        <select id="src_period_id" class="select2 form-select mt-1">
                            <option value="">Pilih Periode Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Departemen</label>
                        <select id="src_department_id" class="select2 form-select mt-1">
                            <option value="">Pilih Departemen</option>
                        </select>

                    </div>
                    <div class="col-md-3">
                        <label>Departemen</label>
                        <select id="src_periode_gaji" class="select2 form-select mt-1">
                            <option value="">Pilih Periode</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                        </select>

                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button id="resetFilter" class="btn btn-secondary w-100">Reset</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="dataGaji" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="selectAllEmployees"></th>
                                <th>No</th> 
                                <th>Nama Karyawan</th>
                                <th>Bank</th>
                                <th>Total Gaji Bruto</th>
                                <th>Aksi</th>
                                <th>Ringkasan Gaji Aktif</th>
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
    <div class="modal-dialog modal-lg modal-dialog-scrollable"> {{-- Menggunakan modal-lg karena banyak field --}}
        <div class="modal-content">

            <form id="employeeForm"> {{-- Ganti ID Form menjadi employeeForm --}}
                @csrf
                {{-- Method Spoofing untuk UPDATE --}}
                <input type="hidden" name="_method" value="POST" id="method_spoofing_employee">
                {{-- ID untuk Edit. Akan berisi hashid --}}
                <input type="hidden" name="id" id="employee_hashid">

                <div class="modal-header">
                    <h5 class="modal-title" id="employeeModalTitle">Form Data Karyawan</h5> {{-- Ganti Title --}}
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">

                        {{-- NIK --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee_nik" class="form-label">NIK</label>
                            <input type="text" name="nik" id="employee_nik" class="form-control" required>
                        </div>

                        {{-- Nama Lengkap --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee_name" class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" id="employee_name" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Email --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee_email" class="form-label">Email</label>
                            <input type="email" name="email" id="employee_email" class="form-control">
                        </div>

                        {{-- Status Aktif --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee_is_active" class="form-label">Status</label>
                            <select name="is_active" id="employee_is_active" class="form-select" required>
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Jabatan (position_id) --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee_position_id" class="form-label">Jabatan</label>
                            <select name="position_id" id="employee_position_id" class="form-select" required>
                                <option value="">Pilih Jabatan</option>
                                {{-- Opsi akan diisi dinamis via AJAX/Controller --}}
                            </select>
                        </div>

                        {{-- Department (department_id) --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee_department_id" class="form-label">Departemen</label>
                            <select name="department_id" id="employee_department_id" class="form-select">
                                <option value="">Pilih Departemen (Opsional)</option>
                                {{-- Opsi akan diisi dinamis via AJAX/Controller --}}
                            </select>
                        </div>
                    </div>

                    {{-- User ID (Jika terintegrasi dengan Auth) --}}
                    <div class="mb-3">
                        <label for="employee_user_id" class="form-label">Akun User </label>
                        <select name="user_id" id="employee_user_id" class="form-select">
                            <option value="">Pilih User (Opsional)</option>
                            {{-- Opsi akan diisi dinamis via AJAX/Controller --}}
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan Karyawan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- MODAL HANYA UNTUK ROLE PERMISSION DIHAPUS karena tidak relevan dengan Gaji --}}

{{-- MODAL TAMBAH/EDIT BANK DETAIL --}}
<div class="modal fade" id="BankDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            {{-- ID Form --}}
            <form id="bankDetailForm">
                @csrf
                {{-- Method Spoofing untuk UPDATE --}}
                <input type="hidden" name="_method" value="POST" id="method_spoofing_bank">
                {{-- ID Detail Bank (hashid) untuk Edit --}}
                <input type="hidden" name="id" id="bank_detail_hashid">

                {{-- ID Karyawan yang sedang diedit/ditambahkan Bank Detailnya --}}
                <input type="hidden" name="employee_id" id="bank_detail_employee_id">

                <div class="modal-header">
                    <h5 class="modal-title" id="bankDetailModalTitle">Detail Bank: <span id="bankDetailEmployeeName"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    {{-- Nama Bank --}}
                    <div class="mb-3">
                        <label for="bank_detail_name" class="form-label">Nama Bank</label>
                        <input type="text" name="bank_name" id="bank_detail_name" class="form-control" required>
                    </div>

                    {{-- Nomor Rekening --}}
                    <div class="mb-3">
                        <label for="bank_detail_account_number" class="form-label">Nomor Rekening</label>
                        <input type="text" name="account_number" id="bank_detail_account_number" class="form-control" required>
                    </div>

                    {{-- Nama Pemilik Rekening --}}
                    <div class="mb-3">
                        <label for="bank_detail_account_name" class="form-label">Nama Pemilik (Sesuai Rekening)</label>
                        <input type="text" name="account_name" id="bank_detail_account_name" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan Detail Bank</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH/EDIT DETAIL GAJI INDIVIDUAL --}}
<div class="modal fade" id="SalaryDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable"> {{-- Menggunakan modal-xl agar tabel riwayat muat --}}
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="salaryDetailModalTitle">Detail Gaji Individual: <span id="salaryDetailEmployeeName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            {{-- Struktur Body dibagi menjadi dua kolom (Form dan Riwayat) --}}
            <div class="modal-body">
                <div class="row">

                    {{-- Kiri: FORM INPUT/EDIT (35% Lebar) --}}
                    <div class="col-md-5 border-end">
                        <h6 class="mb-3 text-primary">Input/Edit Komponen Gaji</h6>
                        <form id="salaryDetailForm">
                            @csrf
                            <input type="hidden" name="_method" value="POST" id="method_spoofing_salary_detail">
                            <input type="hidden" name="id" id="salary_detail_hashid">
                            <input type="hidden" name="employee_id" id="salary_detail_employee_id">

                            {{-- Nama Karyawan (Display Only) --}}
                            <div class="mb-3">
                                <label class="form-label">Karyawan</label>
                                <input type="text" class="form-control" id="salary_detail_employee_name_display" readonly>
                            </div>

                            {{-- 1. Komponen Gaji (component_id) --}}
                            <div class="mb-3">
                                <label for="salary_detail_component_id" class="form-label">Komponen Gaji</label>
                                <select name="component_id" id="salary_detail_component_id" class="form-select" required>
                                    <option value="">Pilih Komponen</option>
                                    {{-- Opsi akan diisi dinamis via AJAX/Controller --}}
                                </select>
                            </div>

                            {{-- 2. Besaran (amount) --}}
                            <div class="mb-3">
                                <label for="salary_detail_amount" class="form-label">Besaran Nilai (Rp/Persen)</label>
                                <input type="number" name="amount" id="salary_detail_amount" class="form-control" step="0.01" required>
                            </div>

                            {{-- 3. Tanggal Efektif (effective_date) --}}
                            <div class="mb-3">
                                <label for="salary_detail_effective_date" class="form-label">Tanggal Mulai Berlaku</label>
                                <input type="date" name="effective_date" id="salary_detail_effective_date" class="form-control" required>
                                <small class="form-text text-muted">Akan digunakan jika tanggalnya terbaru.</small>
                            </div>

                            <div class="d-grid gap-2 mb-3">
                                <button type="submit" class="btn btn-primary">Simpan/Perbarui Detail</button>
                            </div>
                        </form>
                    </div>

                    {{-- Kanan: TABEL RIWAYAT (65% Lebar) --}}
                    <div class="col-md-7">
                        <h6 class="mb-3 text-secondary">Riwayat Besaran Gaji Karyawan Ini</h6>
                        <div class="table-responsive">
                            <table id="salaryDetailHistoryTable" class="table w-100 table-bordered display text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Komponen</th>
                                        <th>Besaran (Rp)</th>
                                        <th>Berlaku Sejak</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Data diisi oleh JavaScript/Datatables --}}
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div> {{-- Akhir modal-body --}}

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>

{{-- MODAL TAMBAH/EDIT INPUT VARIABEL GAJI (SKS, LEMBUR, DLL.) --}}
{{-- MODAL TAMBAH/EDIT INPUT VARIABEL GAJI (Di file employee.blade.php atau file terpisah) --}}
<div class="modal fade" id="PayrollInputModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg"> {{-- Ubah ukuran agar tabel riwayat muat --}}
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="payrollInputModalTitle">Input Variabel Bulanan: <span id="inputEmployeeNameDisplayTitle"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row">

                    {{-- Kiri: FORM INPUT ENTRI TUNGGAL (40%) --}}
                    <div class="col-md-5 border-end">
                        <h6 class="mb-3 text-primary">Entri/Edit Input Variabel</h6>

                        <form id="payrollInputForm">
                            @csrf
                            <input type="hidden" name="_method" value="POST" id="method_spoofing_input">
                            <input type="hidden" name="id" id="payroll_input_hashid">
                            <input type="hidden" name="employee_id" id="input_employee_id">

                            {{-- ... (Field input lainnya: Nama Karyawan Display, Period ID, Variable Key, Value) ... --}}

                            <div class="mb-3">
                                <label for="input_employee_name_display" class="form-label">Karyawan</label>
                                <input type="text" class="form-control" id="input_employee_name_display" readonly>
                            </div>

                            {{-- 2. Periode Gaji --}}
                            <div class="mb-3">
                                <label for="input_period_id" class="form-label">Periode Gaji</label>
                                <select name="period_id" id="input_period_id" class="form-select" required>
                                    <option value="">Pilih Periode Aktif</option>
                                </select>
                            </div>

                            {{-- 3. Kunci Variabel (variable_key) --}}
                            <div class="mb-3">
                                <label for="input_variable_key" class="form-label">Nama Variabel (Key)</label>
                                <input type="text" name="variable_key" id="input_variable_key" class="form-control" required placeholder="Contoh: SKS_INPUT">
                            </div>

                            {{-- 4. Nilai Input (value) --}}
                            <div class="mb-3">
                                <label for="input_value" class="form-label">Nilai Input</label>
                                <input type="number" name="value" id="input_value" class="form-control" step="0.01" required>
                            </div>

                            <div class="d-grid mt-3">
                                <button type="submit" class="btn btn-primary">Simpan Input</button>
                            </div>
                        </form>
                    </div>

                    {{-- Kanan: TABEL RIWAYAT INPUT (60%) --}}
                    <div class="col-md-7">
                        <h6 class="mb-3 text-secondary">Riwayat Input Variabel</h6>
                        <div class="table-responsive">
                            <table id="payrollInputHistoryTable" class="table w-100 table-bordered display text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Periode</th>
                                        <th>Variabel Key</th>
                                        <th>Nilai Input</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Data diisi oleh JavaScript/Datatables --}}
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div> {{-- Akhir modal-body --}}

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>


<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Upload Data Variabel Gaji</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="importForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    <div class="mb-3">
                        <div class="form-group">
                            <label for="period_id">Periode Penggajian</label>
                            <select name="period_id" id="period_id" class="form-select" required>
                                <option value="">Pilih Periode Aktif</option>
                            </select>
                            <div class="invalid-feedback d-none" id="period_id_error"></div>
                        </div>
                    </div> 
                    <div class="mb-3">
                        <a href="https://s.cwcu.ac.id/exel/contoh.xlsx" class="btn btn-danger">File Contoh</a>
                    </div> 
                    <div class="mb-3">
                        <div class="form-group">
                            <label for="file">Pilih File Excel/CSV</label>
                            <input type="file" class="form-control-file" id="file" name="file" required>
                            <small class="form-text text-danger">Pastikan file berisi kolom **nik, variable_key, value**.</small>
                            <div class="invalid-feedback d-none" id="file_error"></div>
                        </div>
                    </div>

                    <div id="alert-area" class="mt-3"></div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary" id="importSubmitBtn">
                        <span id="btnText">Import Data</span>
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="spinner"></span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@push('scripts')
<script>
    const BANK_API_URL = '{{ url("gaji/employee-bank-details") }}';
    const SALARY_DETAIL_API_URL = '{{ url("gaji/employee-salary-details") }}';
    const COMPONENT_API_URL = '{{ url("gaji/salary-components") }}';
    const API_URL = '{{ url("gaji/employees") }}';
    const PAYROLL_INPUT_API_URL = '{{ url("gaji/payroll-inputs") }}';
    const PERIOD_API_URL = '{{ url("gaji/payroll-periods") }}';
    const CSRF_TOKEN = '{{ csrf_token() }}';

    const positionSelect = $('#employee_position_id');
    const departmentSelect = $('#employee_department_id');
    const SrcdepartmentSelect = $('#src_department_id');
    const SrcperiodeSelect = $('#src_periode_gaji');
    const userSelect = $('#employee_user_id');

    let salaryHistoryTable = null;
    let employeeNameD = null;

    function initializeSalaryHistoryTable(employeeHashid) {
        console.log(employeeHashid);
        // Hancurkan Datatables lama jika ada untuk menghindari inisiasi ganda
        if ($.fn.DataTable.isDataTable('#salaryDetailHistoryTable')) {
            salaryHistoryTable.destroy();
        }

        salaryHistoryTable = $('#salaryDetailHistoryTable').DataTable({
            processing: true,
            serverSide: false,
            searching: false,
            paging: false,
            info: false,
            ajax: {
                // Memanggil index controller dengan filter employee_id (Hash ID)
                url: SALARY_DETAIL_API_URL,
                data: {
                    employee_id: employeeHashid
                },
                dataSrc: ''
            },
            columns: [{
                    data: 'component.name',
                    name: 'Komponen'
                },
                {
                    data: 'amount',
                    name: 'Besaran (Rp)',
                    render: function(data) {
                        // Format ke Rupiah
                        return new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0
                        }).format(data);
                    }
                },
                {
                    data: 'effective_date',
                    name: 'Berlaku Sejak',
                    render: function(data) {
                        // Format tanggal YYYY-MM-DD
                        if (data) {
                            return new Date(data).toISOString().split('T')[0];
                        }
                        return '-';
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                        <button class="btn btn-sm btn-warning editSalaryDetailBtn" data-id="${row.hashid}">
                            Edit
                        </button>
                        <button class="btn btn-sm btn-danger deleteSalaryDetailBtn" data-id="${row.hashid}">
                            Hapus
                        </button>
                    `;
                    },
                    orderable: false,
                    searchable: false
                }
            ],
            order: [
                [2, 'desc']
            ] // Urutkan berdasarkan Tanggal Berlaku terbaru
        });
    }

    const componentSelect = $('#salary_detail_component_id');
    loadSelectOptions(COMPONENT_API_URL,
        componentSelect,
        'Pilih Komponen Gaji');

    function loadSelectOptions(url, selectElement, placeholderText) {
        // Hapus opsi lama, kecuali placeholder
        selectElement.find('option:not(:first)').remove();

        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                // Asumsi response adalah array of objects [{id: 'hashid', name: 'Nama'}]

                // Jika data dipaginasi, gunakan response.data
                const data = response.data || response;

                $.each(data, function(index, item) {
                    // ID yang dikirim harus berupa Hashid jika model menggunakan HasHashid
                    const id = item.hashid || item.id;
                    selectElement.append(
                        `<option value="${id}">${item.name}</option>`
                    );
                });
            },
            error: function(xhr, status, error) {
                console.error(`Gagal memuat data dari ${url}:`, error);
                selectElement.append(
                    `<option value="" disabled>Gagal memuat data</option>`
                );
            }
        });
    }

    // --- Pemuatan Data Master ---

    // A. Muat Jabatan (Positions)
    loadSelectOptions('{{ url("gaji/positions") }}?per_page=-1',
        positionSelect,
        'Pilih Jabatan');

    // B. Muat Departemen (Departments)
    loadSelectOptions(' {{ url("gaji/departments") }}?per_page=-1',
        departmentSelect,
        'Pilih Departemen (Opsional)');

    loadSelectOptions(' {{ url("gaji/departments") }}?per_page=-1',
        SrcdepartmentSelect,
        'Pilih Departemen (Opsional)');

    // C. Muat Akun User (Users)
    // Asumsi: Endpoint users.json mengembalikan data [user_id, user_name]
    loadSelectOptions('{{ route("users.json") }}',
        userSelect,
        'Pilih User (Opsional)');


    let payrollInputHistoryTable = null;

    function initializePayrollInputHistoryTable(employeeHashid) {
        // Hancurkan Datatables lama jika ada
        if ($.fn.DataTable.isDataTable('#payrollInputHistoryTable')) {
            payrollInputHistoryTable.destroy();
        }

        payrollInputHistoryTable = $('#payrollInputHistoryTable').DataTable({
            processing: true,
            serverSide: false,
            searching: false,
            paging: false,
            info: false,
            ajax: {
                // Memanggil index controller dengan filter employee_id (Hash ID)
                url: PAYROLL_INPUT_API_URL,
                data: {
                    employee_id: employeeHashid
                },
                dataSrc: '' // Controller mengembalikan array of objects
            },
            columns: [{
                    data: 'period.name',
                    name: 'Periode'
                }, // Ambil nama dari relasi 'period'
                {
                    data: 'variable_key',
                    name: 'Variabel Key'
                },
                {
                    data: 'value',
                    name: 'Nilai Input',
                    render: function(data) {
                        // Tampilkan angka dengan 2 desimal
                        return parseFloat(data).toFixed(2);
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                        <button class="btn btn-sm btn-warning editPayrollInputBtn" data-id="${row.hashid}">
                            Edit
                        </button>
                        <button class="btn btn-sm btn-danger deletePayrollInputBtn" data-id="${row.hashid}">
                            Hapus
                        </button>
                    `;
                    },
                    orderable: false,
                    searchable: false
                }
            ],
            order: [
                [0, 'desc']
            ] // Urutkan berdasarkan Periode terbaru
        });
    }

    $(document).ready(function() {

        $('#src_period_id, #src_department_id, #src_periode_gaji  ').on('change', function() {
            table.ajax.reload();
        });

        $('#resetFilter').on('click', function() {
            $('#src_period_id, #src_department_id, #src_periode_gaji ').val('').trigger('change');
            table.ajax.reload();
        });

        const periodSelectInput = $('#input_period_id');
        const SrcperiodSelect = $('#src_period_id');
        const periodSelect = $('#period_id');

        loadSelectOptions(PERIOD_API_URL + '?is_closed=0', periodSelectInput, 'Pilih Periode Aktif');
        loadSelectOptions(PERIOD_API_URL + '?is_closed=0', periodSelect, 'Pilih Periode Aktif');
        loadSelectOptions(PERIOD_API_URL + '?is_closed=0', SrcperiodSelect, 'Pilih Periode Aktif');

        $(document).on('click', '.payrollInputBtn', function() {
            const employeeHashid = $(this).data('employee-hashid');
            const employeeName = $(this).data('employee-name');

            // Reset form untuk CREATE mode
            $('#payrollInputForm')[0].reset();
            $('#payroll_input_hashid').val('');
            $('#method_spoofing_input').val('POST');

            employeeNameD = employeeName;
            // Set ID dan Nama Karyawan
            $('#input_employee_id').val(employeeHashid);
            $('#input_employee_name_display').val(employeeNameD);
            $('#payrollInputModalTitle').text(`Input Variabel untuk: ${employeeNameD}`);

            // Anda bisa tambahkan logika untuk memuat daftar input yang sudah ada di sini jika diperlukan
            // (Seperti Datatables riwayat di modal Gaji)
            initializePayrollInputHistoryTable(employeeHashid);

            $('#PayrollInputModal').modal('show');
        });

        $('#payrollInputForm').on('submit', function(e) {
            e.preventDefault();

            // ... (Logika AJAX Submission seperti yang sudah dibahas sebelumnya) ...
            const hashid = $('#payroll_input_hashid').val();
            const methodType = $('#method_spoofing_input').val();

            let url = PAYROLL_INPUT_API_URL;
            let dataToSend = $(this).serialize();

            if (hashid && methodType === 'PUT') {
                url = `${PAYROLL_INPUT_API_URL}/${hashid}`;
                dataToSend += '&_method=PUT';
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: dataToSend,
                success: function(res) {
                    Swal.fire({
                        icon: "success",
                        title: res.message,
                        showConfirmButton: false,
                        timer: 1500
                    });

                    // Reload Datatables Riwayat
                    if (payrollInputHistoryTable) {
                        payrollInputHistoryTable.ajax.reload();
                    }

                    // Reset form di bagian kiri
                    $('#payrollInputForm')[0].reset();
                    $('#payroll_input_hashid').val('');
                    $('#method_spoofing_input').val('POST');
                    $('#payrollInputModalTitle').text(`Tambah Input Variabel untuk: ${$('#inputEmployeeNameDisplayTitle').text()}`);
                    $('#input_employee_id').val(res.data.employee.hashid); // Set ulang ID karyawan

                    $('#input_employee_name_display').val(employeeNameD);
                    $('#payrollInputModalTitle').text(`Input Variabel untuk: ${employeeNameD}`);
                },
                error: function(xhr) {
                    // ... (Error handling)
                }
            });
        });

        $(document).on('click', '.deletePayrollInputBtn', function() {
            const hashid = $(this).data('id');
            // ... (Logika Swal Fire dan AJAX DELETE seperti yang sudah dibahas) ...
            Swal.fire({
                title: "Anda Yakin?",
                text: "Input variabel ini akan dihapus!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, Hapus!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${PAYROLL_INPUT_API_URL}/${hashid}`,
                        type: 'POST',
                        data: {
                            _token: CSRF_TOKEN,
                            _method: 'DELETE'
                        },
                        success: function(res) {
                            Swal.fire("Dihapus!", res.message, "success");
                            if (payrollInputHistoryTable) {
                                payrollInputHistoryTable.ajax.reload();
                            }
                        },
                        error: function(xhr) {
                            Swal.fire("Gagal!", xhr.responseJSON.message || "Gagal menghapus input.", "error");
                        }
                    });
                }
            });
        });

        $(document).on('click', '.editPayrollInputBtn', function() {
            const hashid = $(this).data('id');

            $.get(`${PAYROLL_INPUT_API_URL}/${hashid}`)
                .done(function(res) {
                    console.log(hashid);
                    console.log(res);
                    // Set nilai form untuk EDIT
                    $('#payroll_input_hashid').val(res.hashid);
                    $('#input_variable_key').val(res.variable_key);
                    $('#input_value').val(res.value);

                    // Set Hash ID Periode
                    if (res.period && res.period.hashid) {
                        $('#input_period_id').val(res.period.hashid);
                    }

                    $('#method_spoofing_input').val('PUT');
                    $('#payrollInputModalTitle').text(`Edit Input Variabel: ${employeeNameD}`);

                    // Gulir ke atas modal agar pengguna melihat form edit
                    $('#PayrollInputModal .modal-body').animate({
                        scrollTop: 0
                    }, 'fast');
                    $('#PayrollInputModal').modal('show');
                })
                .fail(function(xhr) {
                    console.error("Error fetching input data:", xhr);
                });
        });

        $('#importForm').submit(function(e) {
            e.preventDefault(); // Mencegah submit form bawaan

            // Reset tampilan error
            $('.invalid-feedback').removeClass('d-block').addClass('d-none').text('');
            $('input').removeClass('is-invalid');
            $('#alert-area').empty();

            // Tampilkan loading spinner dan nonaktifkan tombol
            $('#importSubmitBtn').attr('disabled', true);
            $('#btnText').text('Memproses...');
            $('#spinner').removeClass('d-none');

            // Gunakan FormData untuk mengirim data multipart (termasuk file)
            var formData = new FormData(this);

            // 2. Kirim Permintaan AJAX
            $.ajax({
                url: "{{ route('gaji.input.import') }}", // Route yang Anda definisikan: input/import
                type: 'POST',
                data: formData,
                contentType: false, // Penting untuk FormData
                processData: false, // Penting untuk FormData

                // 3. Tangani Respon Sukses (Status 200)
                success: function(response) {
                    // Tampilkan pesan sukses
                    $('#alert-area').html('<div class="alert alert-success">' + response.message + '</div>');
                    table.ajax.reload();
                    // Opsional: Tutup modal setelah jeda singkat
                    setTimeout(function() {
                        $('#importModal').modal('hide');
                        // Jika Anda perlu me-reload halaman atau tabel data:
                        // window.location.reload(); 
                    }, 1500);
                },

                // 4. Tangani Respon Gagal (Status 422, 500)
                error: function(xhr) {
                    console.log(xhr);
                    var response = xhr.responseJSON;

                    if (xhr.status === 422) {
                        // Error Validasi Laravel
                        var errors = response.errors;

                        $('#alert-area').html('<div class="alert alert-warning">Gagal. Cek kembali Periode dan File Anda.</div>');

                        // Tampilkan error di input yang sesuai
                        if (errors.period_id) {
                            $('#period_id').addClass('is-invalid');
                            $('#period_id_error').text(errors.period_id[0]).removeClass('d-none').addClass('d-block');
                        }
                        if (errors.file) {
                            $('#file').addClass('is-invalid');
                            $('#file_error').text(errors.file[0]).removeClass('d-none').addClass('d-block');
                        }
                    } else if (xhr.status === 500 || xhr.status === 403) {
                        // Error Server atau Custom Error (seperti Periode sudah ditutup)
                        var errorMessage = response.message || 'Terjadi kesalahan server yang tidak diketahui.';
                        $('#alert-area').html('<div class="alert alert-danger">Error: ' + errorMessage + '</div>');
                    }
                },

                // 5. Finalisasi (Selalu Dijalankan)
                complete: function() {
                    // Sembunyikan loading spinner dan aktifkan tombol kembali
                    $('#importSubmitBtn').attr('disabled', false);
                    $('#btnText').text('Import Data');
                    $('#spinner').addClass('d-none');
                }
            });
        });

        // --- INISIASI DATATABLES ---
        var table = $('#dataGaji').DataTable({
            responsive: true,
            processing: true,
            serverSide: false, // Gunakan serverSide: true jika data sangat besar
            ajax: {
                // Mengambil data dari method index yang mengembalikan JSON
                url: API_URL,
                dataSrc: '', // Karena controller mengembalikan {success: true, data: [...]}
                data: function(d) {
                    d.period_id = $('#src_period_id').val();
                    d.department_id = $('#src_department_id').val();
                    d.periode_gaji = $('#src_periode_gaji').val();
                    d.is_active = 1;
                }
            },
            buttons: [
                // ... (Tombol Copy, CSV, dll.)
                'copy',
                {
                    extend: 'excelHtml5',
                    text: '<i class="ti ti-file-export me-1"></i> Export Excel',
                    className: 'btn btn-success me-1 mt-2 mb-2',
                    title: 'DATA_GAJI_KARYAWAN', // Judul file Excel yang akan di-download
                    exportOptions: {
                        // Kolom mana yang ingin Anda ekspor (berdasarkan indeks kolom)
                        // Contoh: Ekspor kolom NIK, Name, dan Total Gaji Bruto (indeks 1, 2, 4)
                        columns: [1, 2, 3, 4, 6]
                    }
                },
                {
                    className: 'buttons-reload',
                    text: 'Reload',
                    action: function() {
                        table.ajax.reload();
                    }
                },
                {
                    className: 'btn btn-success me-1 mt-2 mb-2', // Ganti class bawaan DT
                    text: '<i class="ti ti-plus me-1"></i> Upload Variabel Gaji (Excel)',
                    action: function() {
                        $('#importForm')[0].reset();
                        $('#importModalLabel').text('Upload Variabel Gaji  ');
                        $('#alert-area').empty();
                        $('.invalid-feedback').removeClass('d-block').addClass('d-none').text('');
                        $('input').removeClass('is-invalid');
                        $("#importModal").modal('show');
                    }
                },
                {
                    className: 'btn btn-primary me-1 mt-2 mb-2',
                    text: '<i class="ti ti-mail me-1"></i> Kirim Email Slip (Dipilih)',
                    action: function() {
                        sendEmailToSelectedEmployees(table);
                    }
                },
            ],
            columns: [
                {
                    data: 'hashid', // Gunakan hashid sebagai nilai data
                    name: 'Pilih',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        // 'data' di sini adalah hashid
                        return `<input type="checkbox" class="employee-checkbox" value="${data}">`;
                    }
                },
                {
                    data: 'nomor',
                    name: 'No'
                }, 
                {
                    data: 'name',
                    className: 'all',
                    name: 'Name'
                },
                {
                    data: null,
                    name: 'Bank',
                    render: function(data, type, row) {
                        if (row.bank_detail) {
                            const bankName = row.bank_detail.bank_name || '';
                            const accNumber = row.bank_detail.account_number || '';
                            return `${bankName}<br> ${accNumber}`;
                        }
                        return '— Belum Tersedia —';
                    }
                },
                {
                    data: null,
                    name: 'Total Gaji Bruto',
                    render: function(data, type, row) {
                        const salaryDetails = row.salary_detail;
                        const payrollInputs = row.payroll_input;
                        
                        // Konstanta Default jika JSON tidak menyediakan (opsional, tapi disarankan)
                        const DEFAULT_SKS_LIMIT = 12;
                        const DEFAULT_EXCESS_RATE = 35000;
                
                        if (!salaryDetails || !Array.isArray(salaryDetails) || salaryDetails.length === 0) {
                            if (type === 'sort' || type === 'type') {
                                return 0;
                            }
                            return '<span class="text-danger">Rp 0</span>';
                        }
                
                        // --- 1. BUAT LOOKUP INPUT VARIABEL ---
                        const inputLookup = {};
                        if (payrollInputs && Array.isArray(payrollInputs)) {
                            payrollInputs.forEach(input => {
                                inputLookup[input.variable_key] = parseFloat(input.value) || 0;
                            });
                        }
                
                        // --- FUNGSI UTAMA PERHITUNGAN DARI KONFIGURASI JSON ---
                        const calculateFinalAmount = (detail, inputLookup) => {
                            const component = detail.component;
                            if (!component) return 0;
                
                            const baseAmount = parseFloat(detail.amount) || 0;
                            const componentType = component.calculation_type;
                            let finalAmount = baseAmount; // Default untuk Fixed
                
                            if (componentType !== 'Formula' || !component.formula) {
                                return finalAmount; // Kembali ke nominal dasar (untuk Fixed atau non-Formula)
                            }
                
                            try {
                                // Parse string JSON dari kolom 'formula'
                                const formula = JSON.parse(component.formula);
                                const variableKey = formula.variable;
                                const inputValue = inputLookup[variableKey] ?? 0;
                
                                // --- Logika Simple Multiplier (SKS_TUNJ) ---
                                if (formula.type === 'simple_multiplier') {
                                    finalAmount = inputValue * baseAmount;
                
                                // --- Logika Conditional Multiplier (SKS_AJR) ---
                                } else if (formula.type === 'cond_multiplier') {
                                    const limit = formula.limit || DEFAULT_SKS_LIMIT;
                                    const excessRate = formula.excess_rate || DEFAULT_EXCESS_RATE;
                
                                    if (inputValue > limit) {
                                        const sksNormal = limit;
                                        const sksLebih = inputValue - limit;
                                        
                                        const amountNormal = sksNormal * baseAmount;
                                        const amountLebih = sksLebih * excessRate;
                
                                        finalAmount = amountNormal + amountLebih;
                                    } else {
                                        // SKS <= limit
                                        finalAmount = inputValue * baseAmount;
                                    }
                                }
                                
                            } catch (e) {
                                console.error("Error parsing formula JSON or calculation:", e);
                                // Jika parsing gagal, asumsikan jumlahnya 0 atau biarkan sebagai baseAmount (Fixed)
                                finalAmount = 0; 
                            }
                
                            return finalAmount ;
                        };
                        // --- END FUNGSI PERHITUNGAN ---
                
                
                        let totalBruto = 0; // Tunjangan (Earning)
                        let totalPotongan = 0; // Potongan (Deduction)
                
                        // --- 2. ITERASI & HITUNG TOTAL BRUTO DAN POTONGAN ---
                        salaryDetails.forEach(function(detail) {
                            const component = detail.component;
                            if (!component) return;
                
                            const finalAmount = calculateFinalAmount(detail, inputLookup);
                
                            // PENGELOMPOKAN BERDASARKAN TIPE KOMPONEN
                            if (component.type === 'Tunjangan') {
                                totalBruto += finalAmount;
                            } else if (component.type === 'Potongan') {
                                // Potongan fixed atau yang perhitungannya sederhana (seperti Infaq)
                                // Catatan: Jika potongan juga punya formula, harus dimasukkan ke calculateFinalAmount
                                totalPotongan += finalAmount;
                            }
                        });
                
                        totalBersih = totalBruto - totalPotongan;
                
                        // --- 3. KONDISI PENGURUTAN ---
                        if (type === 'sort' || type === 'type') {
                            return totalBersih; // KEMBALIKAN NILAI NUMERIK MENTAH UNTUK SORTING
                        }
                
                        // --- 4. KONDISI TAMPILAN (DISPLAY) ---
                        const totalFormatted = new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0
                        }).format(totalBersih);
                
                        return `<strong class="text-danger">${totalFormatted}</strong>`;
                    }
                },
                {
                    data: null,
                    className: 'none',
                    render: function(data, type, row) {
                        // Ambil nilai hashid periode dari elemen filter
                        const periodHashid = $('#src_period_id').val();

                        let html = '';

                        // Tombol 1: Input Variabel
                        html += `
                            <button class="btn btn-sm btn-info text-white payrollInputBtn me-1 mb-2" 
                                data-employee-hashid="${row.hashid}" 
                                data-employee-name="${row.name}">
                                Input Var.
                            </button>
                        `;

                        // Tombol 2: Detail Gaji (Salary Detail)
                        html += `
                            <button class="btn btn-sm btn-success text-white salaryDetailBtn me-1 mb-2" 
                                data-employee-hashid="${row.hashid}" 
                                data-employee-name="${row.name}">
                                Gaji
                            </button><br>
                        `;

                        
                        // --- LOGIKA KONDISIONAL UNTUK TOMBOL CETAK SLIP ---
                        if (periodHashid) {
                            if (row.wa) {
                                const BASE_URL = window.location.origin;
                                // 1. Dapatkan URL CETAK LENGKAP
                                const printUrlPath = `/gaji/${periodHashid}/${row.hashid}/cetak`;
                                const fullPrintUrl = BASE_URL + printUrlPath; // Menggabungkan origin + path
                                const rawPhone = row.wa.replace(/[^0-9]/g, '');
                                const phoneNumber = rawPhone.startsWith('62') ? rawPhone : '62' + rawPhone.substring(1);
    
                                const periodText = periodHashid ? `Periode ${row.name}` : 'Gaji Terbaru';
    
                                const message = encodeURIComponent(
                                    `Assalamualaikum wr. Wb. 
Bapak/ibu ${row.name}, kami dari bagian Keuangan Universitas Kristen Cipta Wacana ijin melampirkan slip gaji. Berikut adalah informasi slip gaji bapak/ibu.
    
${fullPrintUrl}`
                                );
    
                                // 3. Gabungkan URL
                                const waLink = `https://api.whatsapp.com/send/?phone=${phoneNumber}&text=${message}`;
    
                                // Tombol WA dengan Teks
                                html += `
                                    <a href="${waLink}" target="_blank" class="btn btn-sm btn-warning text-white waBtn me-1" 
                                        data-employee-hashid="${row.hashid}">
                                        <i class="fab fa-whatsapp"></i> WA
                                    </a>
                                `;
                            }
                            // Jika ada period_id yang terpilih, tampilkan tombol "Lihat Slip"

                            // Buat URL cetak slip sesuai dengan route yang sudah kita definisikan:
                            // /gaji/{period_id}/{employee_ids}/cetak
                            const printUrl = `/gaji/${periodHashid}/${row.hashid}/cetak`;

                            html += `
                                <a href="${printUrl}" target="_blank" class="btn btn-sm btn-primary text-white cetakSlipBtn" 
                                    data-employee-hashid="${row.hashid}">
                                    <i class="fas fa-print"></i> Slip
                                </a>
                            `;
                        }

                        return html;
                    },
                    orderable: false,
                    searchable: false
                },
                {
                    data: null,
                    name: 'Ringkasan Gaji Aktif',
                    className: 'none',
                    render: function(data, type, row) {
                        const salaryDetails = row.salary_detail;
                        const payrollInputs = row.payroll_input; 
                
                        if (!salaryDetails || !Array.isArray(salaryDetails) || salaryDetails.length === 0) {
                            return '<span class="text-danger">Belum Ditetapkan</span>';
                        }
                
                        // --- 1. BUAT LOOKUP INPUT VARIABEL ---
                        const inputLookup = {};
                        if (payrollInputs && Array.isArray(payrollInputs)) {
                            payrollInputs.forEach(input => {
                                inputLookup[input.variable_key] = parseFloat(input.value) || 0;
                            });
                        }
                
                        // --- FUNGSI PERHITUNGAN KHUSUS (Termasuk Simulasi) ---
                        const calculateFormulaData = (detail, inputLookup) => {
                            const component = detail.component;
                            if (!component) return { finalAmount: 0, calculationNote: '' };
                        
                            const baseAmount = parseFloat(detail.amount) || 0;
                            const componentType = component.calculation_type;
                            let finalAmount = baseAmount;
                            let calculationNote = '';
                            
                            const DEFAULT_SKS_LIMIT = 12; 
                            const DEFAULT_EXCESS_RATE = 35000; // Default hanya digunakan jika formula.excess_rate kosong
                
                            if (componentType !== 'Formula' || !component.formula) {
                                 // Untuk Fixed atau non-Formula
                                return { finalAmount, calculationNote: (componentType === 'Formula' ? ' (Formula JSON Kosong)' : '') };
                            }
                
                            try {
                                const formula = JSON.parse(component.formula);
                                const variableKey = formula.variable;
                                const inputValue = inputLookup[variableKey] ?? 0;
                                const baseAmountFormatted = new Intl.NumberFormat('id-ID').format(baseAmount);
                
                                // --- Logika Simple Multiplier (Ex: SKS_TUNJ) ---
                                if (formula.type === 'simple_multiplier') {
                                    finalAmount = inputValue * baseAmount;
                                    calculationNote = ` (Simulasi: ${inputValue} x ${baseAmountFormatted})`;
                
                                // --- Logika Conditional Multiplier (Ex: SKS_AJR) ---
                                } else if (formula.type === 'cond_multiplier') {
                                    // Mengambil nilai dari JSON, ini akan membaca 45000
                                    const limit = formula.limit || DEFAULT_SKS_LIMIT;
                                    const excessRate = formula.excess_rate || DEFAULT_EXCESS_RATE; 
                                    const excessRateFormatted = new Intl.NumberFormat('id-ID').format(excessRate);
                                    
                                    if (inputValue > limit) {
                                        const sksNormal = limit;
                                        const sksLebih = inputValue - limit;
                                        
                                        const amountNormal = sksNormal * baseAmount;
                                        const amountLebih = sksLebih * excessRate;
                
                                        finalAmount = amountNormal + amountLebih;
                                        
                                        // CATATAN PENTING: calculationNote menggunakan variabel 'excessRate' dari JSON
                                        calculationNote = ` (Simulasi: ${sksNormal} x ${baseAmountFormatted} + ${sksLebih} x ${excessRateFormatted})`;
                                        
                                    } else {
                                        finalAmount = inputValue * baseAmount;
                                        calculationNote = ` (Simulasi: ${inputValue} x ${baseAmountFormatted})`;
                                    }
                                }
                                
                            } catch (e) {
                                console.error("Error parsing formula JSON for component:", component.name, e);
                                finalAmount = 0; 
                                calculationNote = ' (Error Parse Formula)';
                            }
                
                            return { finalAmount, calculationNote };
                        };
                        // --- END FUNGSI PERHITUNGAN KHUSUS ---
                
                        // --- 2. ITERASI DAN SIMULASI PERHITUNGAN ---
                        let html = '<ul style="padding-left: 15px; margin-bottom: 0;">';
                        const visibleCount = 5;
                
                        salaryDetails.slice(0, visibleCount).forEach(function(detail) {
                            const componentName = detail.component ? detail.component.name : 'Komponen Tidak Dikenal';
                            
                            // Panggil fungsi perhitungan
                            const { finalAmount, calculationNote } = calculateFormulaData(detail, inputLookup);
                            
                            // Format angka final
                            const amountFormatted = new Intl.NumberFormat('id-ID', {
                                minimumFractionDigits: 0
                            }).format(finalAmount);
                
                            html += `<li>${componentName}: Rp ${amountFormatted}${calculationNote}</li>`;
                        });
                
                        // Logika Sisa Komponen
                        if (salaryDetails.length > visibleCount) {
                            const remainingCount = salaryDetails.length - visibleCount;
                            html += `<li>... dan ${remainingCount} komponen lainnya.</li>`;
                        }
                
                        html += '</ul>';
                        return html;
                    }
                },
            ],
            // ... (Konfigurasi Datatables lainnya)
            dom: "lBfrtip",
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
        });
        
        $('#dataGaji').on('change', '#selectAllEmployees', function() {
            $('.employee-checkbox').prop('checked', $(this).prop('checked'));
        });
        
        const EMAIL_API_URL = '{{ url("gaji/send-salary-slips") }}'; // << HARAP GANTI DENGAN ROUTE ANDA

        function sendEmailToSelectedEmployees(table) {
            const periodHashid = $('#src_period_id').val();
            const checkedEmployeeIds = [];
        
            // 1. Ambil Hash ID Karyawan yang dicentang
            $('.employee-checkbox:checked').each(function() {
                checkedEmployeeIds.push($(this).val());
            });
        
            if (!periodHashid) {
                Swal.fire('Perhatian!', 'Harap **Pilih Periode Aktif** terlebih dahulu.', 'warning');
                return;
            }
        
            if (checkedEmployeeIds.length === 0) {
                Swal.fire('Perhatian!', 'Pilih minimal satu karyawan yang akan dikirimi email.', 'warning');
                return;
            }
        
            // 2. Konfirmasi Pengiriman
            Swal.fire({
                title: "Kirim Email Slip Gaji?",
                text: `Anda akan mengirim slip gaji untuk ${checkedEmployeeIds.length} karyawan pada periode ini.`,
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Ya, Kirim!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Mengirim...",
                        text: "Harap tunggu, proses ini mungkin memakan waktu.",
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
        
                    // 3. Kirim Permintaan AJAX
                    $.ajax({
                        url: EMAIL_API_URL,
                        type: 'POST',
                        data: {
                            _token: CSRF_TOKEN,
                            period_id: periodHashid,
                            employee_ids: checkedEmployeeIds
                        },
                        success: function(res) {
                            Swal.fire("Terkirim!", res.message, "success");
                            // Opsional: Hilangkan centang setelah berhasil
                            $('#selectAllEmployees').prop('checked', false);
                            $('.employee-checkbox').prop('checked', false);
                            table.ajax.reload();
                        },
                        error: function(xhr) {
                            const message = xhr.responseJSON.message || "Gagal mengirim email. Cek log server.";
                            Swal.fire("Gagal!", message, "error");
                        }
                    });
                }
            });
        }

        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print, .buttons-reload").addClass("btn btn-primary me-1 mt-2 mb-2");


        $(document).on('click', '.salaryDetailBtn', function() {
            const employeeHashid = $(this).data('employee-hashid');
            const employeeName = $(this).data('employee-name');

            employeeNameD = employeeName;

            // Set field tersembunyi
            $('#salary_detail_employee_id').val(employeeHashid);
            $('#salaryDetailEmployeeName').text(employeeName);

            // Buka modal untuk menambahkan entri baru.
            // Catatan: Anda mungkin ingin memuat LIST history dari detail gaji di sini, 
            // tetapi untuk CRUD sederhana, kita langsung buka form tambah.

            // Reset form untuk entri baru
            $('#salaryDetailForm')[0].reset();
            $('#salary_detail_employee_name_display').val(employeeName);
            $('#salary_detail_hashid').val('');
            $('#method_spoofing_salary_detail').val('POST');
            $('#salaryDetailModalTitle').text(`Tambah Detail Gaji: ${employeeName}`);

            // --- Muat Tabel Riwayat ---
            initializeSalaryHistoryTable(employeeHashid);

            $('#SalaryDetailModal').modal('show');

            // PENTING: Untuk EDIT, Anda perlu membuat TOMBOL EDIT terpisah di dalam LIST DETAIL Gaji
            // yang akan memanggil endpoint show/edit untuk mengisi form ini.
        });

        $(document).on('click', '.editSalaryDetailBtn', function() {
            const hashid = $(this).data('id');

            // Ambil data detail gaji spesifik
            $.get(`${SALARY_DETAIL_API_URL}/${hashid}`)
                .done(function(res) {
                    // Set nilai form untuk EDIT
                    $('#salary_detail_hashid').val(res.hashid);

                    // Gunakan hashid dari relasi untuk select field
                    if (res.component && res.component.hashid) {
                        $('#salary_detail_component_id').val(res.component.hashid);
                    }

                    $('#salary_detail_amount').val(res.amount);

                    // Format tanggal ISO string (YYYY-MM-DD)
                    if (res.effective_date) {
                        $('#salary_detail_effective_date').val(new Date(res.effective_date).toISOString().split('T')[0]);
                    }

                    $('#method_spoofing_salary_detail').val('PUT');
                    $('#salaryDetailModalTitle').text(`Edit Detail Gaji: ${employeeNameD}`);

                    // Gulir ke atas modal agar pengguna melihat form edit
                    $('#SalaryDetailModal .modal-body').animate({
                        scrollTop: 0
                    }, 'fast');
                })
                .fail(function(xhr) {
                    console.error("Error fetching salary detail for edit:", xhr);
                });
        });

        $('#salaryDetailForm').on('submit', function(e) {
            e.preventDefault();

            const hashid = $('#salary_detail_hashid').val();
            const methodType = $('#method_spoofing_salary_detail').val();

            let url = SALARY_DETAIL_API_URL;
            let dataToSend = $(this).serialize();

            if (hashid && methodType === 'PUT') {
                url = `${SALARY_DETAIL_API_URL}/${hashid}`;
                // Tambahkan method spoofing untuk PUT
                dataToSend += '&_method=PUT';
            }

            $.ajax({
                url: url,
                type: 'POST', // Selalu POST untuk AJAX, metode sebenarnya di data
                data: dataToSend,
                success: function(res) {
                    Swal.fire({
                        icon: "success",
                        title: res.message,
                        showConfirmButton: false,
                        timer: 1500
                    });

                    // Reload Datatables Riwayat
                    salaryHistoryTable.ajax.reload();

                    // Setelah sukses, reset form untuk siap menerima input baru
                    $('#salaryDetailForm')[0].reset();
                    $('#salary_detail_hashid').val('');

                    $('#salary_detail_employee_name_display').val(employeeNameD);
                    $('#salaryDetailModalTitle').text(`Tambah Detail Gaji: ${employeeNameD}`);
                    $('#method_spoofing_salary_detail').val('POST');
                    $('#salary_detail_employee_id').val(res.data.employee.hashid); // Set ulang ID karyawan
                },
                error: function(xhr) {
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

        $(document).on('click', '.deleteSalaryDetailBtn', function() {
            const hashid = $(this).data('id');
            Swal.fire({
                title: "Anda Yakin?",
                text: "Detail Gaji ini akan dihapus permanen!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${SALARY_DETAIL_API_URL}/${hashid}`,
                        type: 'POST',
                        data: {
                            _token: CSRF_TOKEN,
                            _method: 'DELETE'
                        },
                        success: function(res) {
                            Swal.fire("Dihapus!", res.message, "success");
                            salaryHistoryTable.ajax.reload(); // Reload tabel riwayat
                        },
                        error: function() {
                            Swal.fire("Gagal!", "Gagal menghapus detail gaji.", "error");
                        }
                    });
                }
            });
        });

        // --- LOGIC CRUD VIA AJAX ---



        // 2. SIMPAN (INSERT/UPDATE)
        $('#employeeForm').on('submit', function(e) {
            e.preventDefault();

            const hashid = $('#employee_hashid').val();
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


        $(document).on('click', '.bankDetailBtn', function() {
            const employeeHashid = $(this).data('employee-hashid');
            const bankHashid = $(this).data('bank-hashid');
            const employeeName = $(this).data('employee-name');

            // Reset Form Bank
            $('#bankDetailForm')[0].reset();
            $('#bankDetailEmployeeName').text(employeeName);
            $('#bank_detail_employee_id').val(employeeHashid);
            $('#bank_detail_hashid').val('');
            $('#method_spoofing_bank').val('POST');

            if (bankHashid) {
                // Jika Hash ID Bank ada, ini adalah operasi EDIT
                $.get(`${BANK_API_URL}/${bankHashid}`)
                    .done(function(res) {
                        $('#bank_detail_hashid').val(res.hashid);
                        $('#bank_detail_name').val(res.bank_name);
                        $('#bank_detail_account_number').val(res.account_number);
                        $('#bank_detail_account_name').val(res.account_name);
                        $('#method_spoofing_bank').val('PUT'); // Ubah metode untuk UPDATE
                        $('#bankDetailModalTitle').text(`Edit Bank: ${employeeName}`);
                        $('#BankDetailModal').modal('show');
                        console.log(res);
                    })
                    .fail(function(xhr) {
                        console.error("Error fetching bank data:", xhr);
                    });
            } else {
                // Jika Hash ID Bank TIDAK ada, ini adalah operasi CREATE
                $('#bankDetailModalTitle').text(`Tambah Bank Baru: ${employeeName}`);
                $('#BankDetailModal').modal('show');
            }
        });

        // 5. SIMPAN/UPDATE BANK DETAIL
        $('#bankDetailForm').on('submit', function(e) {
            e.preventDefault();

            const hashid = $('#bank_detail_hashid').val();
            const methodType = $('#method_spoofing_bank').val();

            let url = BANK_API_URL;
            let dataToSend = $(this).serialize();

            if (hashid && methodType === 'PUT') {
                url = `${BANK_API_URL}/${hashid}`;
                dataToSend += '&_method=PUT'; // Tambahkan method spoofing untuk PUT
            }

            // Hapus field ID (hashid) agar tidak mengganggu proses decoding di controller
            // dataToSend = dataToSend.replace(`&id=${hashid}`, ''); 

            $.ajax({
                url: url,
                type: 'POST', // Selalu POST, method spoofing di data
                data: dataToSend,
                success: function(res) {
                    Swal.fire({
                        icon: "success",
                        title: res.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    $('#BankDetailModal').modal('hide');
                    table.ajax.reload(); // Reload tabel utama karyawan untuk update status bank
                },
                error: function(xhr) {
                    // Penanganan error validasi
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
    });
</script>
@endpush

@endsection