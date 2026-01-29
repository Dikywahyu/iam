<!-- View: sarpras.aset-individual -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">Pelacakan Aset Individual</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="#">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Sarpras</li>
                                <li class="breadcrumb-item" aria-current="page">Aset Individual</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-3 text-center mb-n5">
                        <img src="{{ asset('adm/assets/images/breadcrumb/ChatBc.png') }}" alt="image" class="img-fluid mb-n4" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                {{-- Filter Status Aset --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="filter_status" class="form-label">Filter Status:</label>
                        <select id="filter_status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Pengajuan Pemusnahan">Pengajuan Pemusnahan</option>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Dipinjam">Dipinjam</option>
                            <option value="Perbaikan">Perbaikan</option>
                            <option value="Musnah">Musnah</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="asetIndividualTable" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Unik</th>
                                <th>Nama Barang</th>
                                <th>Jenis Barang</th>
                                <th>Kondisi</th>
                                <th>Status</th>
                                <th>Tgl Perolehan</th>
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

{{-- MODAL FORM CRUD --}}
<div class="modal fade" id="AsetIndividualModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Form Aset Individual</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="asetIndividualForm">
                    @csrf
                    <input type="hidden" name="id" id="aset_individual_hashid">

                    <div class="mb-3">
                        <label for="jenis_barang_hashid" class="form-label">Jenis Barang (Master)</label>
                        {{-- Dropdown ini harus diisi via AJAX dari JenisBarangController --}}
                        <select name="jenis_barang_hashid" id="jenis_barang_hashid" class="form-select" required>
                            <option value="">Pilih Jenis Barang</option>
                        </select>
                        <small class="text-danger">Catatan: Jenis barang tidak dapat diubah setelah disimpan.</small>
                    </div>

                    <div class="mb-3">
                        <label for="kode_unik" class="form-label">Kode Unik Aset</label>
                        <input type="text" name="kode_unik" id="kode_unik" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="kondisi" class="form-label">Kondisi Saat Ini</label>
                        <select name="kondisi" id="kondisi" class="form-select" required>
                            <option value="Baik">Baik</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                        </select>
                    </div>

                    <div class="mb-3" id="status_aset_div">
                        <label for="status_aset" class="form-label">Status Aset</label>
                        <select name="status_aset" id="status_aset" class="form-select" required>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Dipinjam" disabled>Dipinjam</option>
                            <option value="Perbaikan" disabled>Perbaikan</option>
                            <option value="Musnah" disabled>Musnah</option>
                        </select>
                        <small class="text-muted">Status 'Dipinjam'/'Perbaikan' biasanya diubah via Transaksi.</small>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan</label>
                        <input type="date" name="tanggal_perolehan" id="tanggal_perolehan" class="form-control">
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" form="asetIndividualForm" id="btnSimpan">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(function() {
        const API_URL = '{{ url("sarpras/aset-individual") }}';
        const JENIS_BARANG_API = '{{ url("sarpras/jenis-barang") }}'; // Endpoint untuk Dropdown
        let isEditMode = false;

        // --- Inisialisasi Dropdown Jenis Barang ---
        function loadJenisBarangDropdown() {
            $.ajax({
                url: JENIS_BARANG_API,
                type: 'GET',
                data: {
                    per_page: 9999
                }, // Ambil semua data untuk dropdown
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
        const table = $('#asetIndividualTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: API_URL,
                data: function(d) {
                    // Kirim data filter status ke server
                    d.status = $('#filter_status').val();
                },
                dataSrc: 'data'
            },
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'kode_unik',
                    name: 'kode_unik'
                },
                {
                    data: 'nama_aset',
                    name: 'nama_aset'
                },
                // Mengambil nama relasi Jenis Barang
                {
                    data: 'jenis_barang.nama_barang',
                    name: 'jenis_barang.nama_barang',
                    defaultContent: '-'
                },
                {
                    data: 'kondisi',
                    name: 'kondisi'
                },
                {
                    data: 'status_aset',
                    name: 'status_aset',
                    render: function(data) {
                        // Styling status
                        let badgeClass = '';
                        if (data === 'Tersedia') badgeClass = 'bg-success';
                        else if (data === 'Dipinjam') badgeClass = 'bg-warning';
                        else if (data === 'Perbaikan') badgeClass = 'bg-info';
                        else if (data === 'Musnah') badgeClass = 'bg-danger';
                        else if (data === 'Pengajuan Pemusnahan') badgeClass = 'bg-danger';
                        return `<span class="badge ${badgeClass}">${data}</span>`;
                    }
                },
                {
                    data: 'tanggal_perolehan',
                    name: 'tanggal_perolehan',
                    defaultContent: '-'
                },
                {
                    data: null,
                    render: function(data) {
                        // Batasi Aksi Edit/Delete jika aset sedang dipinjam/musnah
                        let disabled = (data.status_aset !== 'Tersedia') ? 'disabled' : '';
                        return `
                        <button class="btn btn-warning btn-sm editBtn" data-id="${data.hashid}">Edit</button>
                        <button class="btn btn-danger btn-sm deleteBtn" data-id="${data.hashid}" ${disabled}>Hapus</button>
                    `;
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
                    text: 'Tambah Aset Individual',
                    className: 'btn btn-primary mb-2 mt-2',
                    action: function() {
                        $('#asetIndividualForm')[0].reset();
                        $('#aset_individual_hashid').val('');
                        $('#modalTitle').text('Tambah Aset Individual');
                        $('#btnSimpan').text('Simpan');
                        isEditMode = false;

                        // Aktifkan kembali input yang tidak boleh diubah saat edit
                        $('#jenis_barang_hashid').prop('disabled', false).attr('required', 'required');
                        $('#status_aset_div').hide(); // Sembunyikan status di mode tambah
                        $('#AsetIndividualModal').modal('show');
                    }
                }
            ]
        });

        // Event saat dropdown filter berubah
        $('#filter_status').on('change', function() {
            table.ajax.reload();
        });

        // Panggil saat halaman pertama kali load
        loadJenisBarangDropdown();

        // === STORE & UPDATE (AJAX SUBMIT) ===
        $('#asetIndividualForm').on('submit', function(e) {
            e.preventDefault();

            const hashid = $('#aset_individual_hashid').val();
            const url = hashid ? `${API_URL}/${hashid}` : API_URL;

            const formData = $(this).serializeArray();

            if (hashid) {
                formData.push({
                    name: '_method',
                    value: 'PUT'
                });
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: $.param(formData),
                success: function(res) {
                    Swal.fire('Berhasil!', res.message, 'success');
                    $('#AsetIndividualModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    const message = xhr.responseJSON.message || 'Gagal menyimpan data.';
                    Swal.fire('Gagal!', message, 'error');
                }
            });
        });

        // === EDIT (GET DATA) ===
        $(document).on('click', '.editBtn', function() {
            const hashid = $(this).data('id');
            $('#modalTitle').text('Edit Aset Individual');
            $('#btnSimpan').text('Perbarui');
            isEditMode = true;

            $.get(`${API_URL}/${hashid}`, function(res) {
                const d = res;

                $('#aset_individual_hashid').val(d.hashid);
                $('#kode_unik').val(d.kode_unik);
                $('#kondisi').val(d.kondisi);
                $('#tanggal_perolehan').val(d.tanggal_perolehan);
                $('#status_aset').val(d.status_aset);

                // Nonaktifkan input Jenis Barang dan Kode Unik saat edit (best practice)
                $('#jenis_barang_hashid').prop('disabled', true).removeAttr('required');
                // Tampilkan status aset untuk diedit (biasanya hanya kondisi yang diizinkan)
                $('#status_aset_div').show();
                console.log(d);

                $('#AsetIndividualModal').modal('show');
            }).fail(function() {
                Swal.fire('Gagal!', 'Gagal mengambil data.', 'error');
            });
        });

        // === DELETE ===
        $(document).on('click', '.deleteBtn', function() {
            const hashid = $(this).data('id');
            Swal.fire({
                title: 'Yakin ingin menghapus aset?',
                text: "Pastikan aset tidak sedang digunakan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${API_URL}/${hashid}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(res) {
                            Swal.fire('Terhapus!', res.message, 'success');
                            table.ajax.reload();
                        },
                        error: function(xhr) {
                            const message = xhr.responseJSON.message || 'Gagal menghapus data.';
                            Swal.fire('Gagal!', message, 'error');
                        }
                    });
                }
            });
        });
    });
</script>
@endpush