<!-- View: sarpras.peminjaman -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <h4 class="fw-semibold mb-8">Transaksi Peminjaman Aset</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="#">Sarpras</a></li>
                        <li class="breadcrumb-item" aria-current="page">Peminjaman Aset</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                {{-- Filter Status Peminjaman --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="filter_status" class="form-label">Filter Status:</label>
                        <select id="filter_status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Dipinjam">Dipinjam</option>
                            <option value="Dikembalikan">Dikembalikan</option>
                            <option value="Terlambat">Terlambat</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="peminjamanTable" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Aset Pinjam</th>
                                <th>Peminjam</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Rencana Kembali</th>
                                <th>Tgl Aktual Kembali</th>
                                <th>Status</th>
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

{{-- MODAL FORM PENGAJUAN / PENGEMBALIAN --}}
<div class="modal fade" id="PeminjamanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Form Peminjaman Aset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="peminjamanForm">
                    @csrf
                    <input type="hidden" name="id" id="peminjaman_hashid">
                    <input type="hidden" name="action_type" id="action_type"> {{-- POST atau PUT/RETURN --}}

                    <div class="mb-3">
                        <label for="aset_individual_hashid" class="form-label">Pilih Aset (Tersedia)</label>
                        {{-- Dropdown diisi dari AsetIndividualController (Filter status=Tersedia) --}}
                        <select name="aset_individual_hashid" id="aset_individual_hashid" class="form-select select2-aset" required>
                            <option value="">Pilih Aset</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_pinjam" class="form-label">Tanggal Peminjaman</label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_kembali_rencana" class="form-label">Tanggal Rencana Kembali</label>
                        <input type="date" name="tanggal_kembali_rencana" id="tanggal_kembali_rencana" class="form-control" required>
                    </div>

                    {{-- Bagian ini hanya muncul saat Petugas mencatat pengembalian --}}
                    <div class="mb-3" id="return_section" style="display:none;">
                        <label for="tanggal_kembali_aktual" class="form-label fw-bold text-success">Tanggal Kembali Aktual</label>
                        <input type="date" name="tanggal_kembali_aktual" id="tanggal_kembali_aktual" class="form-control">
                        <small class="text-danger">Aksi ini akan mengubah status aset menjadi Tersedia kembali.</small>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" form="peminjamanForm" id="btnSimpan">Ajukan Peminjaman</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Ambil data autentikasi dari Blade
    const CURRENT_USER_ID = "{{ Auth::check() ? Auth::id() : 'null' }}";
    const USER_ROLE = '{{ Auth::user()->getRoleNames()->first() }}';

    // Konstanta Elemen Select2
    const $asetDropdown = $('#aset_individual_hashid');
    const SELECT2_CONFIG = {
        placeholder: "Cari dan pilih aset...",
        // Gunakan parent yang tepat agar tampilan dropdown tidak terpotong oleh modal
        dropdownParent: $('#PeminjamanModal .modal-content')
    };

    $(function() {
        const API_URL = '{{ url("sarpras/peminjaman") }}';
        const ASET_API = '{{ url("sarpras/aset-individual") }}';

        // --- Inisialisasi Select2 Dasar (HANYA SEKALI) ---
        $asetDropdown.select2(SELECT2_CONFIG);

        // --- Fungsi Pemuatan Dropdown Aset Tersedia ---
        function loadAsetDropdown() {
            // Hancurkan Select2 sementara saat memuat data agar tidak error
            $asetDropdown.select2('destroy');

            $.ajax({
                url: ASET_API,
                type: 'GET',
                success: function(res) {
                    const select2Data = [];

                    // Tambahkan placeholder
                    select2Data.push({
                        id: '',
                        text: 'Pilih Aset yang Bermasalah'
                    });

                    $.each(res.data, function(i, item) {
                        // Hanya tampilkan aset yang BISA dipinjam (Tersedia dan Baik)
                        if (item.status_aset === 'Tersedia' && item.kondisi === 'Baik') {
                            select2Data.push({
                                id: item.hashid,
                                text: `${item.kode_unik} - ${item.jenis_barang.nama_barang} (Kondisi: ${item.kondisi})`
                            });
                        }
                    });

                    // Isi ulang opsi Select2
                    $asetDropdown.empty();
                    $.each(select2Data, function(i, data) {
                        const newOption = new Option(data.text, data.id, false, false);
                        $asetDropdown.append(newOption);
                    });

                    // Inisialisasi kembali Select2
                    $asetDropdown.select2(SELECT2_CONFIG);
                    $asetDropdown.val('').trigger('change');
                }
            }).fail(function() {
                $asetDropdown.select2(SELECT2_CONFIG); // Inisialisasi kembali meskipun gagal
            });
        }

        // ... (Kode DataTables tetap sama) ...
        const table = $('#peminjamanTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: API_URL,
                dataSrc: 'data',
                data: function(d) {
                    d.status = $('#filter_status').val();
                },
                error: function(xhr) {
                    console.error('AJAX Error Peminjaman:', xhr);
                }
            },
            // ... (Kolom-kolom DataTables tetap sama) ...
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'aset_individual.kode_unik',
                    name: 'aset_individual.kode_unik',
                    render: function(data, type, row) {
                        const nama = row.aset_individual.jenis_barang ? row.aset_individual.jenis_barang.nama_barang : 'N/A';
                        return `${data} (${nama})`;
                    }
                },
                {
                    data: 'peminjam.name',
                    name: 'peminjam.name',
                    defaultContent: '-'
                },
                {
                    data: 'tanggal_pinjam',
                    name: 'tanggal_pinjam'
                },
                {
                    data: 'tanggal_kembali_rencana',
                    name: 'tanggal_kembali_rencana'
                },
                {
                    data: 'tanggal_kembali_aktual',
                    name: 'tanggal_kembali_aktual',
                    defaultContent: '-'
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function(data) {
                        let badgeClass = '';
                        if (data === 'Dipinjam') badgeClass = 'bg-warning';
                        else if (data === 'Dikembalikan') badgeClass = 'bg-success';
                        else if (data === 'Terlambat') badgeClass = 'bg-danger';
                        return `<span class="badge ${badgeClass}">${data}</span>`;
                    }
                },
                {
                    data: null,
                    render: function(data) {
                        let actions = '';
                        if (data.status === 'Dipinjam' && (USER_ROLE === 'Super Admin' || USER_ROLE === 'petugas_sarpras')) {
                            actions += `<button class="btn btn-success btn-sm returnBtn" data-id="${data.hashid}">Kembalikan</button>`;
                        } else if (data.status === 'Dikembalikan') {
                            actions += `<button class="btn btn-info btn-sm detailBtn" data-id="${data.hashid}">Detail</button>`;
                        }
                        return actions;
                    },
                    orderable: false,
                    searchable: false
                }
            ],
            dom: "lBfrtip",
            buttons: [{
                    text: 'Reload',
                    action: function(e, dt, node, config) {
                        dt.ajax.reload();
                    }
                },
                {
                    text: 'Ajukan Peminjaman',
                    className: 'btn btn-primary mb-2 mt-2',
                    action: function() {
                        $('#peminjamanForm')[0].reset();
                        $('#peminjaman_hashid').val('');
                        $('#action_type').val('STORE');
                        $('#modalTitle').text('Ajukan Peminjaman');
                        $('#btnSimpan').text('Ajukan Peminjaman').show(); // Tampilkan tombol simpan

                        $('#return_section').hide();

                        // Aktifkan field pengajuan
                        $asetDropdown.prop('disabled', false); // Aktifkan Select2
                        $asetDropdown.select2(SELECT2_CONFIG); // Re-inisialisasi tampilan Select2
                        $('#tanggal_pinjam, #tanggal_kembali_rencana').prop('disabled', false);

                        loadAsetDropdown();
                        $('#PeminjamanModal').modal('show');
                    }
                }
            ]
        });

        $('#filter_status').on('change', function() {
            table.ajax.reload();
        });

        // === 1. STORE & UPDATE (AJAX SUBMIT) ===
        $('#peminjamanForm').on('submit', function(e) {
            e.preventDefault();
            // ... (Logika AJAX Submit tetap sama) ...
            const hashid = $('#peminjaman_hashid').val();
            const actionType = $('#action_type').val();

            let url = API_URL;
            let method = 'POST';

            if (actionType === 'RETURN') {
                url = `${API_URL}/${hashid}`;
                method = 'PUT';
            }

            const formData = $(this).serializeArray();

            if (method === 'PUT') {
                formData.push({
                    name: '_method',
                    value: 'PUT'
                });
            }

            // Tambahkan token CSRF untuk POST/PUT
            formData.push({
                name: '_token',
                value: $('meta[name="csrf-token"]').attr('content') // Pastikan meta tag CSRF ada
            });

            $.ajax({
                url: url,
                type: 'POST',
                data: $.param(formData),
                success: function(res) {
                    Swal.fire('Berhasil!', res.message, 'success');
                    $('#PeminjamanModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON.errors;
                    let message = xhr.responseJSON.message || 'Gagal memproses transaksi.';
                    if (errors) {
                        message = Object.values(errors).flat().join('<br>');
                    }
                    Swal.fire('Gagal!', message, 'error');
                }
            });
        });

        // === 2. PENCATATAN PENGEMBALIAN (RETURN) ===
        $(document).on('click', '.returnBtn', function() {
            const hashid = $(this).data('id');

            $('#tanggal_kembali_aktual').attr('required', 'required');

            $('#action_type').val('RETURN');
            $('#modalTitle').text('Catat Pengembalian Aset');
            $('#btnSimpan').text('Selesaikan Pengembalian').show();

            $.get(`${API_URL}/${hashid}`, function(res) {
                const d = res;
                const aset = d.aset_individual;

                if (!aset) {
                    Swal.fire('Error', 'Data aset yang dipinjam sudah tidak ditemukan.', 'error');
                    return;
                }

                const jenisNama = aset.jenis_barang ? aset.jenis_barang.nama_barang : 'Jenis Barang Tidak Ditemukan';
                const kodeUnik = aset.kode_unik || 'N/A';
                const asetHashid = aset.hashid || '';

                $('#peminjaman_hashid').val(d.hashid);

                // --- PERBAIKAN SELECT2 RETURN MODE ---
                // 1. Bersihkan Select2
                $asetDropdown.empty();
                // 2. Tambahkan opsi aset yang sedang dipinjam
                $asetDropdown.append(`<option value="${asetHashid}" selected>${kodeUnik} - ${jenisNama}</option>`);
                // 3. Pastikan Select2 dinonaktifkan dengan benar
                $asetDropdown.prop('disabled', true);
                $asetDropdown.select2(SELECT2_CONFIG); // Inisialisasi/refresh tampilan
                // ------------------------------------

                $('#tanggal_pinjam').val(d.tanggal_pinjam).prop('disabled', true);
                $('#tanggal_kembali_rencana').val(d.tanggal_kembali_rencana).prop('disabled', true);

                const today = new Date().toISOString().slice(0, 10);
                $('#tanggal_kembali_aktual').val(d.tanggal_kembali_aktual || today); // Isi jika sudah ada/baru

                $('#return_section').show();

                $('#PeminjamanModal').modal('show');
            }).fail(function(xhr) {
                let message = xhr.responseJSON ? xhr.responseJSON.message : 'Gagal mengambil data peminjaman.';
                Swal.fire('Gagal!', message, 'error');
            });
        });

        // === 3. DETAIL ===
        $(document).on('click', '.detailBtn', function() {
            const hashid = $(this).data('id');
            $('#action_type').val('DETAIL');
            $('#modalTitle').text('Detail Peminjaman Aset');
            $('#btnSimpan').hide();

            $.get(`${API_URL}/${hashid}`, function(res) {
                const d = res;
                const aset = d.aset_individual;

                $('#peminjaman_hashid').val(d.hashid);

                // --- PERBAIKAN SELECT2 DETAIL MODE ---
                $asetDropdown.empty();
                $asetDropdown.append(`<option value="${aset.hashid}" selected>${aset.kode_unik} - ${aset.jenis_barang.nama_barang}</option>`);
                $asetDropdown.prop('disabled', true); // Nonaktifkan Select2
                $asetDropdown.select2(SELECT2_CONFIG); // Re-inisialisasi tampilan
                // ------------------------------------

                $('#tanggal_pinjam').val(d.tanggal_pinjam).prop('disabled', true);
                $('#tanggal_kembali_rencana').val(d.tanggal_kembali_rencana).prop('disabled', true);
                $('#tanggal_kembali_aktual').val(d.tanggal_kembali_aktual).prop('disabled', true);

                $('#return_section').show(); // Tampilkan tanggal aktual
                $('#tanggal_kembali_aktual').removeAttr('required'); // Hapus required jika ada

                $('#PeminjamanModal').modal('show');
            }).fail(function() {
                Swal.fire('Gagal!', 'Gagal mengambil data peminjaman.', 'error');
            });
        });


        // Reset form saat modal ditutup
        $('#PeminjamanModal').on('hidden.bs.modal', function() {
            $('#peminjamanForm')[0].reset();
            $('#peminjaman_hashid').val('');
            $('#action_type').val('STORE'); // Default ke store
            $('#btnSimpan').show(); // Pastikan tombol simpan terlihat

            $('#tanggal_kembali_aktual').removeAttr('required'); // Hapus required

            // Aktifkan semua field utama
            $asetDropdown.prop('disabled', false);
            $('#tanggal_pinjam, #tanggal_kembali_rencana, #tanggal_kembali_aktual').prop('disabled', false);

            $asetDropdown.select2(SELECT2_CONFIG); // Re-inisialisasi tampilan Select2

            $('#return_section').hide();
        });

        // Panggil pertama kali saat dokumen siap
        loadAsetDropdown();
    });
</script>
@endpush