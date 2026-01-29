<!-- View: sarpras.pengadaan -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <h4 class="fw-semibold mb-8">Transaksi Pengadaan Barang</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="#">Sarpras</a></li>
                        <li class="breadcrumb-item" aria-current="page">Pengadaan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="pengadaanTable" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Barang</th>
                                <th>Nama Aset</th>
                                <th>Sifat</th>
                                <th>Tgl Pengadaan</th>
                                <th>Jumlah (Unit)</th>
                                <th>Harga Satuan</th>
                                <th>Supplier</th>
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

{{-- MODAL FORM PENGADAAN --}}
<div class="modal fade" id="PengadaanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Form Pengadaan Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="pengadaanForm">
                    @csrf
                    <input type="hidden" name="id" id="pengadaan_hashid">
                    <input type="hidden" name="action_type" id="action_type"> {{-- STORE atau REVIEW --}}

                    {{-- FIELD UTAMA TRANSAKSI --}}
                    <div class="mb-3">
                        <label for="jenis_barang_hashid" class="form-label">Jenis Barang</label>
                        <select name="jenis_barang_hashid" id="jenis_barang_hashid" class="form-select" required>
                            <option value="">Pilih Jenis Barang</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nama_aset" class="form-label">Nama Aset</label>
                        <input type="text" name="nama_aset" id="nama_aset" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_pengadaan" class="form-label">Tanggal Pengadaan</label>
                        <input type="date" name="tanggal_pengadaan" id="tanggal_pengadaan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah Unit</label>
                        <input type="number" name="jumlah" id="jumlah" class="form-control" required min="1">
                    </div>

                    <div class="mb-3">
                        <label for="harga_satuan" class="form-label">Harga Satuan (Rp.)</label>
                        <input type="number" name="harga_satuan" id="harga_satuan" class="form-control" required min="0">
                    </div>

                    <div class="mb-3">
                        <label for="supplier" class="form-label">Supplier</label>
                        <input type="text" name="supplier" id="supplier" class="form-control">
                    </div>

                    <hr>

                    {{-- SECTION STATUS UPDATE (Hanya untuk Review/Petugas) --}}
                    <div class="mb-3" id="status_review_section" style="display:none;">
                        <h6 class="fw-bold text-primary">Update Status Pengadaan</h6>
                        <label for="status_pengadaan" class="form-label">Status Saat Ini</label>
                        <select name="status_pengadaan" id="status_pengadaan" class="form-select">
                            <option value="Pengajuan">Pengajuan</option>
                            <option value="Dibelanjakan">Dibelanjakan</option>
                            <option value="Ditolak">Ditolak</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                        <small class="text-danger">Mengubah status ke 'Selesai' akan membuat unit Aset Individual baru.</small>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" form="pengadaanForm" id="btnSimpan">Simpan Transaksi</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const CURRENT_USER_ID = "{{ Auth::check() ? Auth::id() : 'null' }}";
    const USER_ROLE = '{{ Auth::user()->getRoleNames()->first() }}';
    $(function() {
        const API_URL = '{{ url("sarpras/pengadaan") }}';
        const JENIS_BARANG_API = '{{ url("sarpras/jenis-barang") }}';
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // --- Helper untuk format mata uang ---
        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        };

        // --- Inisialisasi Dropdown Jenis Barang ---
        function loadJenisBarangDropdown() {
            $.ajax({
                url: JENIS_BARANG_API,
                type: 'GET',
                data: {
                    per_page: 9999
                },
                success: function(res) {
                    const dropdown = $('#jenis_barang_hashid');
                    dropdown.empty().append('<option value="">Pilih Jenis Barang</option>');
                    $.each(res.data, function(i, item) {
                        dropdown.append(`<option value="${item.hashid}">${item.nama_barang}</option>`);
                    });
                }
            });
        }

        // --- Inisialisasi Datatables ---
        const table = $('#pengadaanTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: API_URL,
                dataSrc: 'data',
                error: function(xhr) {
                    console.error('AJAX Error Pengadaan:', xhr);
                    Swal.fire('Error', 'Gagal memuat data pengadaan.', 'error');
                }
            },
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                // Eager Loaded Data: jenis_barang.nama_barang
                {
                    data: 'jenis_barang.nama_barang',
                    name: 'jenis_barang.nama_barang',
                    defaultContent: '-'
                },
                {
                    data: 'jenis_barang.sifat_aset',
                    name: 'jenis_barang.sifat_aset',
                    render: function(data) {
                        let badge = data === 'Habis Pakai' ? 'bg-danger' : 'bg-success';
                        return `<span class="badge ${badge}">${data}</span>`;
                    }
                },
                {
                    data: 'nama_aset',
                    name: 'nama_aset'
                },
                {
                    data: 'tanggal_pengadaan',
                    name: 'tanggal_pengadaan'
                },
                {
                    data: 'jumlah',
                    name: 'jumlah'
                },
                {
                    data: 'harga_satuan',
                    name: 'harga_satuan',
                    render: function(data) {
                        return formatRupiah(data);
                    }
                },
                {
                    data: 'supplier',
                    name: 'supplier',
                    defaultContent: '-'
                },
                {
                    data: 'status_pengadaan',
                    name: 'status_pengadaan',
                    render: function(data) {
                        if (data === "Pengajuan") {
                            return `<span class="badge bg-info">${data}</span>`;
                        } else if (data === "Dibelanjakan") {
                            return `<span class="badge bg-warning">${data}</span>`;
                        } else if (data === "Ditolak") {
                            return `<span class="badge bg-danger">${data}</span>`;
                        } else if (data === "Selesai") {
                            return `<span class="badge bg-success">${data}</span>`;
                        }
                    }
                },
                {
                    data: null,
                    render: function(data) {
                        let actions = '';

                        // Tombol Review/Detail untuk Petugas/Super Admin
                        if (USER_ROLE === 'Super Admin' || USER_ROLE === 'petugas_sarpras') {
                            let btnClass = data.status_pengadaan !== 'Selesai' ? 'btn-primary reviewBtn' : 'btn-info detailBtn';
                            let btnText = data.status_pengadaan !== 'Selesai' ? 'Review' : 'Detail';
                            actions += `<button class="btn btn-sm ${btnClass} me-1" data-id="${data.hashid}">${btnText}</button>`;
                        }

                        // Tombol Batalkan hanya untuk peminjam sendiri jika statusnya menunggu
                        if (data.user_id_peminjam === CURRENT_USER_ID && data.status_pengadaan === 'Pengajuan') {
                            actions += `<button class="btn btn-danger btn-sm deleteBtn" data-id="${data.hashid}">Batalkan</button>`;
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
                    text: 'Tambah Pengadaan',
                    className: 'btn btn-primary mb-2 mt-2',
                    action: function() {
                        $('#pengadaanForm')[0].reset();
                        $('#pengadaan_hashid').val('');
                        $('#modalTitle').text('Transaksi Pengadaan Baru');
                        $('#btnSimpan').text('Simpan Transaksi');

                        // Pastikan semua field aktif saat STORE
                        $('#pengadaanForm input, #pengadaanForm select').prop('disabled', false);
                        $('#btnSimpan').show();

                        loadJenisBarangDropdown();
                        $('#PengadaanModal').modal('show');
                    }
                }
            ]
        });

        loadJenisBarangDropdown();

        // === 1. STORE (AJAX SUBMIT) ===
        $('#pengadaanForm').on('submit', function(e) {
            e.preventDefault();

            const hashid = $('#pengadaan_hashid').val();

            // 1. Hitung URL yang benar (Tergantung ada/tidaknya hashid)
            const url = hashid ? `${API_URL}/${hashid}` : API_URL;

            // Data dikirim sebagai array serial
            const formData = $(this).serializeArray();

            // 2. Tambahkan _method=PUT jika update (Method Spoofing)
            if (hashid) {
                formData.push({
                    name: '_method',
                    value: 'PUT'
                });

                // PENTING: Saat UPDATE STATUS, kita hanya perlu mengirim ID, Token, dan Status.
                // Asumsi Anda sudah mengaktifkan/menonaktifkan field di event handler reviewBtn.
            }

            // --- KODE KOREKSI ADA DI BAWAH ---
            $.ajax({
                url: url, // <-- GUNAKAN VARIABEL URL YANG SUDAH DIHITUNG
                type: 'POST', // Kirim selalu sebagai POST, Laravel akan melihat _method=PUT
                data: $.param(formData),
                success: function(res) {
                    Swal.fire('Berhasil!', res.message, 'success');
                    $('#PengadaanModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    console.log(xhr);
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = xhr.responseJSON.message || 'Gagal mencatat pengadaan.';

                    if (errors) {
                        errorMessage = Object.values(errors).flat().join('<br>');
                    } else if (xhr.status === 405) {
                        // Tambahkan penanganan error spesifik 405 Method Not Allowed
                        errorMessage = 'Terjadi kesalahan rute. Cek apakah Anda mencoba UPDATE tanpa ID.';
                    }

                    Swal.fire('Gagal!', errorMessage, 'error');
                }
            });
        });

        $(document).on('click', '.reviewBtn', function() {
            const hashid = $(this).data('id');
            $('#modalTitle').text('Review & Update Status Pengadaan');
            $('#btnSimpan').text('Update Status');

            $.get(`${API_URL}/${hashid}`, function(res) {
                const d = res;

                // 1. Isi Data Utama (ReadOnly)
                $('#pengadaan_hashid').val(d.hashid);
                $('#nama_aset').val(d.nama_aset);
                $('#tanggal_pengadaan').val(d.tanggal_pengadaan);
                $('#jumlah').val(d.jumlah);
                $('#harga_satuan').val(d.harga_satuan);
                $('#supplier').val(d.supplier);

                // Set Jenis Barang (ReadOnly)
                $('#jenis_barang_hashid').empty().append(`<option selected>${d.jenis_barang.nama_barang}</option>`);

                // Nonaktifkan semua field pengajuan
                $('#pengadaanForm input:not(#status_pengadaan), #pengadaanForm select:not(#status_pengadaan)').prop('disabled', true);

                // 2. Aktifkan dan Set Status Review Section
                $('#status_review_section').show();
                $('#status_pengadaan').val(d.status_pengadaan).prop('disabled', false); // Aktifkan input status

                $('#btnSimpan').show(); // Tampilkan tombol untuk submit update status
                $('#PengadaanModal').modal('show');
            }).fail(function() {
                Swal.fire('Gagal!', 'Gagal mengambil data review.', 'error');
            });
        });

        // === 2. SHOW (DETAIL) ===
        $(document).on('click', '.detailBtn', function() {
            const hashid = $(this).data('id');
            $('#modalTitle').text('Detail Transaksi Pengadaan');
            $('#btnSimpan').hide(); // Sembunyikan tombol simpan

            $.get(`${API_URL}/${hashid}`, function(res) {
                const d = res;

                const sifatAset = d.jenis_barang.sifat_aset || 'N/A';
                $('#jenis_barang_hashid').empty().append(
                    `<option selected>${d.jenis_barang.nama_barang} (${sifatAset})</option>`
                );

                // Tampilkan data yang sudah ada (hanya mode baca)
                $('#pengadaan_hashid').val(d.hashid);


                $('#nama_aset').val(d.nama_aset);
                $('#tanggal_pengadaan').val(d.tanggal_pengadaan);
                $('#jumlah').val(d.jumlah);
                $('#harga_satuan').val(d.harga_satuan);
                $('#supplier').val(d.supplier);

                // Tambahkan keterangan visual untuk Petugas/Admin saat Review
                if (d.status_pengadaan === 'Selesai' && d.aset_dibuat === 1) {
                    $('#status_review_section').after(`<p class="text-success fw-bold mt-3">Tercatat: ${d.jumlah} unit aset/stok sudah dibuat sebagai Aset ${sifatAset}.</p>`);
                } else if (d.status_pengadaan === 'Selesai' && d.aset_dibuat === 0) {
                    $('#status_review_section').after('<p class="text-danger fw-bold mt-3">ERROR: Status Selesai, tetapi aset/stok belum dicatat!</p>');
                }

                // Nonaktifkan semua field input saat mode Detail
                $('#pengadaanForm input, #pengadaanForm select').prop('disabled', true);

                $('#PengadaanModal').modal('show');
            }).fail(function() {
                Swal.fire('Gagal!', 'Gagal mengambil data detail pengadaan.', 'error');
            });
        });

        // Reset form saat modal ditutup
        $('#PengadaanModal').on('hidden.bs.modal', function() {
            $('#pengadaanForm')[0].reset();
            // Pastikan semua field aktif kembali setelah modal ditutup
            $('#pengadaanForm input, #pengadaanForm select').prop('disabled', false);
            $('#btnSimpan').show();
            loadJenisBarangDropdown(); // Refresh dropdown jika ada perubahan data master
        });
    });
</script>
@endpush