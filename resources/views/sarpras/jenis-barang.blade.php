<!-- View: sarpras.jenis-barang -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">Master Jenis Barang</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a class="text-muted text-decoration-none" href="#">Home</a>
                                </li>
                                <li class="breadcrumb-item" aria-current="page">Sarpras</li>
                                <li class="breadcrumb-item" aria-current="page">Jenis Barang</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-3 text-center mb-n5">
                        {{-- Ganti dengan ikon Sarpras jika ada --}}
                        <img src="{{ asset('adm/assets/images/breadcrumb/ChatBc.png') }}" alt="image" class="img-fluid mb-n4" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    {{-- Ganti ID tabel menjadi jenisBarangTable --}}
                    <table id="jenisBarangTable" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Spesifikasi</th>
                                <th>Lokasi Standar</th>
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
<div class="modal fade" id="JenisBarangModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Form Jenis Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="jenisBarangForm">
                    @csrf
                    {{-- ID akan diisi dengan hashid saat edit --}}
                    <input type="hidden" name="id" id="jenis_barang_hashid">

                    <div class="mb-3">
                        <label for="sifat_aset" class="form-label">Sifat Aset</label>
                        <select name="sifat_aset" id="sifat_aset" class="form-select" required>
                            <option value="Individual">Aset Individual (Non-Habis Pakai)</option>
                            <option value="Habis Pakai">Aset Habis Pakai (Consumable)</option>
                        </select>
                        <small class="text-muted">Pilih 'Individual' jika perlu dicatat per unit (laptop, kursi), pilih 'Habis Pakai' jika dicatat sebagai stok (pulpen, kertas).</small>
                    </div>

                    <div class="mb-3">
                        <label for="nama_barang" class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" id="nama_barang" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="lokasi_standar" class="form-label">Lokasi Standar Penyimpanan</label>
                        <input type="text" name="lokasi_standar" id="lokasi_standar" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="spesifikasi" class="form-label">Spesifikasi Detail</label>
                        <textarea name="spesifikasi" id="spesifikasi" class="form-control" rows="5"></textarea>
                        {{-- Tidak perlu Summernote untuk spesifikasi kecuali memang dibutuhkan --}}
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" form="jenisBarangForm" id="btnSimpan">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- SweetAlert harus di-include jika belum di layout --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(function() {
        // Hapus inisialisasi Summernote karena tidak diperlukan untuk JenisBarang
        // if ($('#spesifikasi').length) {
        //     $('#spesifikasi').summernote({ ... });
        // }

        const API_URL = '{{ url("sarpras/jenis-barang") }}'; // Gunakan nama route yang benar

        const table = $('#jenisBarangTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true, // Ubah ke serverSide jika menggunakan pagination Laravel
            ajax: {
                url: API_URL,
                dataSrc: 'data' // Sesuaikan dengan format pagination Laravel (data.data) atau ubah controller

            },
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'nama_barang'
                },
                {
                    data: 'spesifikasi',
                    defaultContent: '-'
                },
                {
                    data: 'lokasi_standar',
                    defaultContent: '-'
                },
                {
                    data: null,
                    render: function(data) {
                        return `
                            <button class="btn btn-warning btn-sm editBtn" data-id="${data.hashid}">Edit</button>
                            <button class="btn btn-danger btn-sm deleteBtn" data-id="${data.hashid}">Hapus</button>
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
                    text: 'Tambah Jenis Barang',
                    className: 'btn btn-primary mb-2 mt-2',
                    action: function() {
                        $('#jenisBarangForm')[0].reset();
                        $('#jenis_barang_hashid').val('');
                        $('#modalTitle').text('Tambah Jenis Barang');
                        $('#btnSimpan').text('Simpan');
                        $('#JenisBarangModal').modal('show');
                    }
                }
            ]
        });


        // === 1. STORE & UPDATE (AJAX SUBMIT) ===
        $('#jenisBarangForm').on('submit', function(e) {
            e.preventDefault();

            const hashid = $('#jenis_barang_hashid').val();
            // Jika hashid ada, kita UPDATE (PUT), jika tidak ada, kita STORE (POST)
            const url = hashid ? `${API_URL}/${hashid}` : API_URL;
            const method = hashid ? 'PUT' : 'POST';

            // Data dikirim sebagai JSON karena tidak ada file upload
            const formData = $(this).serializeArray();

            // Tambahkan _method=PUT jika update (Laravel requires this for PUT/PATCH via AJAX)
            if (hashid) {
                formData.push({
                    name: '_method',
                    value: 'PUT'
                });
            }

            $.ajax({
                url: url,
                type: 'POST', // Kirim selalu sebagai POST, lalu override dengan _method=PUT
                data: $.param(formData), // Kirim data sebagai application/x-www-form-urlencoded
                success: function(res) {
                    Swal.fire('Berhasil!', res.message, 'success');
                    $('#JenisBarangModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = xhr.responseJSON.message || 'Gagal menyimpan data.';

                    if (errors) {
                        // Tampilkan error validasi
                        errorMessage = Object.values(errors).flat().join('<br>');
                    }
                    Swal.fire('Gagal!', errorMessage, 'error');
                }
            });
        });

        // === 2. EDIT (GET DATA) ===
        $(document).on('click', '.editBtn', function() {
            const hashid = $(this).data('id');
            $('#modalTitle').text('Edit Jenis Barang');
            $('#btnSimpan').text('Perbarui');

            $.get(`${API_URL}/${hashid}`, function(res) { // Panggil show(), bukan edit()
                const d = res; // Controller mengembalikan model langsung

                $('#jenis_barang_hashid').val(d.hashid);
                $('#nama_barang').val(d.nama_barang);
                $('#lokasi_standar').val(d.lokasi_standar);
                $('#spesifikasi').val(d.spesifikasi);
                $('#sifat_aset').val(d.sifat_aset);

                $('#JenisBarangModal').modal('show');
            }).fail(function() {
                Swal.fire('Gagal!', 'Gagal mengambil data.', 'error');
            });
        });

        // === 3. DELETE ===
        $(document).on('click', '.deleteBtn', function() {
            const hashid = $(this).data('id');
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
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