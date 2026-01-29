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
                        <label>Posisi</label>
                        <select id="src_position_id" class="select2 form-select mt-1">
                            <option value="">Pilih Posisi</option>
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
                    {{-- Ganti ID dan Header Tabel --}}
                    <table id="dataGaji" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Feeder</th>
                                <th>NIK</th>
                                <th>Name</th>
                                <th>NIDN</th>
                                <th>WhatsApp</th>
                                <th>Email</th>
                                <th>Periode Gaji</th>
                                <th>Ket</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>User</th>
                                <th>User Email</th>
                                <th>Bank</th>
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

                <div class="modal-body" style="overflow-y: auto; max-height: 75vh;">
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

                        {{-- Wa --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee_indn" class="form-label">NIDN</label>
                            <input type="number" name="indn" id="employee_indn" class="form-control">
                        </div>

                        {{-- Wa --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee_periode_gaji" class="form-label">Periode Gaji</label>
                            <input type="number" name="periode_gaji" id="employee_periode_gaji" class="form-control">
                        </div>

                        {{-- Wa --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee_ket" class="form-label">ket</label>
                            <input type="text" name="ket" id="employee_ket" class="form-control">
                        </div>

                        {{-- Wa --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee_wa" class="form-label">WhatsApp</label>
                            <input type="number" name="wa" id="employee_wa" class="form-control">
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


                        {{-- User ID (Jika terintegrasi dengan Auth) --}}
                        <div class="col-md-6 mb-3">
                            <div class="mb-3">
                                <label for="employee_user_id" class="form-label">Akun User </label>
                                <select name="user_id" id="employee_user_id" class="form-select">
                                    <option value="">Pilih User (Opsional)</option>
                                    {{-- Opsi akan diisi dinamis via AJAX/Controller --}}
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="mb-3">
                                <label for="employee_feeder_dosen_id" class="form-label text-primary fw-bold">Hubungkan dengan Data Dosen (Feeder)</label>
                                <select name="feeder_dosen_id" id="employee_feeder_dosen_id" class="form-select select2-dosen">
                                    <option value="">-- Cari Dosen atau Lewati Jika Bukan Dosen --</option>
                                </select>

                            </div>
                        </div>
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
    const SrcpositionSelect = $('#src_position_id');
    const departmentSelect = $('#employee_department_id');
    const SrcdepartmentSelect = $('#src_department_id');
    const SrcperiodeSelect = $('#src_periode_gaji');
    const userSelect = $('#employee_user_id');

    let salaryHistoryTable = null;
    let employeeNameD = null;

    $('.select2-dosen').select2({
        dropdownParent: $('#GajiModal'),
        placeholder: 'Pilih Dosen...',
        allowClear: true,
        minimumInputLength: 0, // Langsung muncul tanpa ketik
        ajax: {
            url: '{{ route("dosenpt.index") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    keyword: params.term // Mengirim apa yang diketik user ke controller
                };
            },
            processResults: function(response) {
                // Karena controller return ['data' => $feeders], ambil dari response.data
                return {
                    results: $.map(response.data, function(item) {
                        return {
                            text: (item.nidn || item.nuptk) + ' - ' + item.nama_dosen,
                            id: item.hashid || item.id,
                            // Data tambahan untuk auto-fill
                            nik_feeder:  (item.nuptk || item.nidn),
                            nama_feeder: item.nama_dosen,
                            nidn_feeder: item.nidn
                        }
                    })
                };
            },
            cache: true
        }
    });

    $('.select2-dosen').on('select2:select', function(e) {
        const data = e.params.data;
        $('#employee_nik').val(data.nik_feeder);
        $('#employee_indn').val(data.nidn_feeder);
    });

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
    loadSelectOptions('{{ url("gaji/positions") }}?per_page=-1',
        SrcpositionSelect,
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

        $('#src_position_id, #src_department_id, #src_periode_gaji  ').on('change', function() {
            table.ajax.reload();
        });

        $('#resetFilter').on('click', function() {
            $('#src_position_id, #src_department_id, #src_periode_gaji ').val('').trigger('change');
            table.ajax.reload();
        });

        const periodSelectInput = $('#input_period_id');


        loadSelectOptions(PERIOD_API_URL + '?is_closed=0', periodSelectInput, 'Pilih Periode Aktif');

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
                    d.position_id = $('#src_position_id').val();
                    d.department_id = $('#src_department_id').val();
                    d.periode_gaji = $('#src_periode_gaji').val();
                    d.is_active = 1;
                }
            },
            buttons: [
                // ... (Tombol Copy, CSV, dll.)
                {
                    extend: 'excel',
                    text: 'Ekspor ke Excel',
                    filename: 'Laporan_Gaji_' + new Date().toISOString().slice(0, 10),

                    exportOptions: {
                        // Pilih kolom yang terlihat saat ini
                        columns: ':visible',

                        format: {
                            body: function(data, row, column, node) {

                                // PERBAIKAN: Mengubah indeks kolom dari 0 menjadi 1
                                if (column === 1) {
                                    // Tambahkan Zero Width Non-Joiner agar Excel memperlakukan data sebagai TEKS
                                    return "'" + data;
                                }

                                return data;
                            }
                        }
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
                    className: 'buttons-tambah',
                    text: 'Feeder',
                    action: function(e, dt, node, config) {
                        Swal.fire({
                            title: 'Sedang Mengambil Data...',
                            text: 'Harap tunggu, proses ini sedang menghubungkan ke server feeder.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading(); // Menampilkan spinner loading
                            }
                        });
                        $.get(`/campus/getdosen`, function(res) {
                            console.log(res)
                            if (res.error_code == 0) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Data berhasil di dapat",
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                                table.ajax.reload();
                            } else {
                                Swal.fire({
                                    type: "error",
                                    title: "Oops...",
                                    text: res.error_desc,
                                    footer: "<a href>Why do I have this issue?</a>",
                                });
                            }
                        });
                    }
                },
                {
                    className: 'btn btn-success me-1 mt-2 mb-2', // Ganti class bawaan DT
                    text: '<i class="ti ti-plus me-1"></i> Tambah Data',
                    action: function() {
                        $('#employeeForm')[0].reset();
                        $('#employee_hashid').val(''); // Kosongkan ID untuk Create 
                        $('#departmentModalTitle').text('Tambah Karyawan Baru');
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
                    // data: null is often used when using the render function
                    data: null,
                    name: 'Feeder',
                    render: function(data, type, row) {
                        // Cek apakah relasi bank_detail ada
                        if (row.feeder_dosen) {
                            const id_dosen = row.feeder_dosen.id_dosen || '';

                            return `
                            <div class="btn-group btn-group-sm" role="group">
                                <button id="btnGroupDrop1" type="button" class="btn bg-primary-subtle text-primary  dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Laporan
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                    <a class="dropdown-item" target="_blank" href="../../campus/dataaktivitasmengajardosen/${id_dosen}">Aktivitas Mengajar Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="../../campus/datadosenpembimbing/${id_dosen}">Dosen Pembimbing</a>
                                    <a class="dropdown-item" target="_blank" href="../../campus/datadosenpengajarkelaskuliah/${id_dosen}">Dosen Pengajar Kelas Kuliah</a>
                                    <a class="dropdown-item" target="_blank" href="../../campus/datamahasiswabimbingandosen/${id_dosen}">Mahasiswa Bimbingan Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="../../campus/datadetailpenugasandosen/${id_dosen}">Detail Penugasan Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="../../campus/datariwayatfungsionaldosen/${id_dosen}">Riwayat Fungsional Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="../../campus/datariwayatpangkatdosen/${id_dosen}">Riwayat Pangkat Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="../../campus/datariwayatpendidikandosen/${id_dosen}">Riwayat Pendidikan Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="../../campus/datariwayatsertifikasidosen/${id_dosen}">Riwayat Sertifikasi Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="../../campus/datariwayatpenelitiandosen/${id_dosen}">Riwayat Penelitian Dosen</a>
                                </div>
                            </div> 
                        `;
                        }

                        // Jika tidak ada detail bank, tampilkan pesan
                        return '';
                    }
                },
                {
                    data: 'nik',
                    name: 'NIK'
                },
                {
                    data: 'name',
                    name: 'Name'
                },
                {
                    data: 'indn',
                    name: 'NIDN'
                },
                {
                    data: 'wa',
                    name: 'WhatsApp'
                },
                {
                    data: 'email',
                    name: 'Email'
                },
                {
                    data: 'periode_gaji',
                    name: 'Periode Gaji'
                },
                {
                    data: 'ket',
                    name: 'ket'
                },
                {
                    data: 'position.name',
                    name: 'Position'
                },
                {
                    data: 'department.name',
                    name: 'Department'
                },
                {
                    data: 'user.name',
                    name: 'User'
                },
                {
                    data: 'user.email',
                    name: 'User Email'
                },
                {
                    // data: null is often used when using the render function
                    data: null,
                    name: 'Bank',
                    render: function(data, type, row) {
                        // Cek apakah relasi bank_detail ada
                        if (row.bank_detail) {
                            const bankName = row.bank_detail.bank_name || '';
                            const accNumber = row.bank_detail.account_number || '';

                            // Format output: Nama Bank (Nomor Rekening)
                            return `${bankName}  ${accNumber} `;
                        }

                        // Jika tidak ada detail bank, tampilkan pesan
                        return '— Belum Tersedia —';
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return ` 
                            <button class="btn btn-sm btn-info text-white payrollInputBtn me-1" 
                                data-employee-hashid="${row.hashid}" 
                                data-employee-name="${row.name}">
                                Input Var.
                            </button>
                            <button class="btn btn-sm btn-success text-white salaryDetailBtn me-1" 
                                data-employee-hashid="${row.hashid}" 
                                data-employee-name="${row.name}">
                                Gaji
                            </button>
                            <button class="btn btn-sm btn-info text-white bankDetailBtn" 
                                data-employee-hashid="${row.hashid}" 
                                data-bank-hashid="${row.bank_detail ? row.bank_detail.hashid : ''}"
                                data-employee-name="${row.name}">
                                Bank
                            </button>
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

        // 1. OPEN MODAL EDIT
        $(document).on('click', '.editGajiBtn', function() {
            const hashid = $(this).data('id');
            // Ganti route '/roles' menjadi API_URL/{hashid}
            $.get(`${API_URL}/${hashid}`, function(res) {
                $('#employee_hashid').val(res.hashid);
                $('#employee_nik').val(res.nik);
                $('#employee_indn').val(res.indn);
                $('#employee_periode_gaji').val(res.periode_gaji);
                $('#employee_ket').val(res.ket);
                $('#employee_wa').val(res.wa);
                $('#employee_name').val(res.name);
                $('#employee_email').val(res.email);
                $('#employee_is_active').val(res.is_active);
                if (res.position && res.position.hashid) {
                    $('#employee_position_id').val(res.position.hashid);
                } else {
                    $('#employee_position_id').val(''); // Kosongkan jika tidak ada
                }

                // C. Departemen (department_id)
                if (res.department && res.department.hashid) {
                    $('#employee_department_id').val(res.department.hashid);
                } else {
                    $('#employee_department_id').val('');
                }

                // D. User ID (user_id)
                // Pastikan Anda memuat relasi user atau mendapatkan hashid user_id di controller
                if (res.user && res.user.hashid) { // Asumsi: Karyawan punya relasi ke User bernama 'user'
                    $('#employee_user_id').val(res.user.hashid);
                } else if (res.user_id_hash) { // Jika hashid dihitung sebagai properti
                    $('#employee_user_id').val(res.user_id_hash);
                } else {
                    $('#employee_user_id').val('');
                }
                $('#departmentModalTitle').text('Edit Karyawan: ' + res.name);

                // Set checkbox is_active
                $('#department_is_active').prop('checked', res.is_active);

                $('#GajiModal').modal('show');
            }).fail(function(xhr) {
                console.error("Error fetching data:", xhr);
            });
        });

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
                    console.error("AJAX Error Response:", xhr);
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
                text: "Data Karyawan ini akan dihapus permanen!",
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
                        error: function() {
                            Swal.fire("Gagal!", "Gagal menghapus data Karyawan.", "error");
                        }
                    });
                }
            });
        });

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