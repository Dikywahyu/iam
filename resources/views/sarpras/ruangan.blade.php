<!-- View: sarpras.ruangan -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <h4 class="fw-semibold mb-8">Master Ruangan</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="#">Sarpras</a></li>
                        <li class="breadcrumb-item" aria-current="page">Ruangan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="ruanganTable" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Ruangan</th>
                                <th>Kode Ruangan</th>
                                <th>Kapasitas</th>
                                <th>Deskripsi/Fasilitas</th>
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

{{-- MODAL FORM CRUD RUANGAN --}}
<div class="modal fade" id="RuanganModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Form Data Ruangan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="ruanganForm">
                    @csrf
                    <input type="hidden" name="id" id="ruangan_hashid">

                    <div class="mb-3">
                        <label for="nama_ruangan" class="form-label">Nama Ruangan</label>
                        <input type="text" name="nama_ruangan" id="nama_ruangan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="kode_ruangan" class="form-label">Kode Ruangan</label>
                        <input type="text" name="kode_ruangan" id="kode_ruangan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="kapasitas" class="form-label">Kapasitas (Orang)</label>
                        <input type="number" name="kapasitas" id="kapasitas" class="form-control" min="1">
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi/Fasilitas</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status Ruangan</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Sedang Digunakan">Sedang Digunakan</option>
                            <option value="Perawatan">Perawatan</option>
                        </select>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" form="ruanganForm" id="btnSimpan">Simpan</button>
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
        const API_URL = '{{ url("sarpras/ruangan") }}';

        // --- Inisialisasi Datatables ---
        const table = $('#ruanganTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: API_URL,
                dataSrc: 'data'
            },
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'nama_ruangan',
                    name: 'nama_ruangan'
                },
                {
                    data: 'kode_ruangan',
                    name: 'kode_ruangan'
                },
                {
                    data: 'kapasitas',
                    name: 'kapasitas'
                },
                {
                    data: 'deskripsi',
                    name: 'deskripsi',
                    defaultContent: '-'
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function(data) {
                        let badgeClass = '';
                        if (data === 'Tersedia') badgeClass = 'bg-success';
                        else if (data === 'Sedang Digunakan') badgeClass = 'bg-warning';
                        else if (data === 'Perawatan') badgeClass = 'bg-danger';
                        return `<span class="badge ${badgeClass}">${data}</span>`;
                    }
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
                    text: 'Tambah Ruangan',
                    className: 'btn btn-primary mb-2 mt-2',
                    action: function() {
                        $('#ruanganForm')[0].reset();
                        $('#ruangan_hashid').val('');
                        $('#modalTitle').text('Tambah Ruangan Baru');
                        $('#btnSimpan').text('Simpan');
                        $('#RuanganModal').modal('show');
                    }
                }
            ]
        });

        // === 1. STORE & UPDATE (AJAX SUBMIT) ===
        $('#ruanganForm').on('submit', function(e) {
            e.preventDefault();

            const hashid = $('#ruangan_hashid').val();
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
                    $('#RuanganModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    const message = xhr.responseJSON.message || 'Gagal menyimpan data.';
                    Swal.fire('Gagal!', message, 'error');
                }
            });
        });

        // === 2. EDIT (GET DATA) ===
        $(document).on('click', '.editBtn', function() {
            const hashid = $(this).data('id');
            $('#modalTitle').text('Edit Ruangan');
            $('#btnSimpan').text('Perbarui');

            $.get(`${API_URL}/${hashid}`, function(res) {
                const d = res;

                $('#ruangan_hashid').val(d.hashid);
                $('#nama_ruangan').val(d.nama_ruangan);
                $('#kode_ruangan').val(d.kode_ruangan);
                $('#kapasitas').val(d.kapasitas);
                $('#deskripsi').val(d.deskripsi);
                $('#status').val(d.status);

                $('#RuanganModal').modal('show');
            }).fail(function() {
                Swal.fire('Gagal!', 'Gagal mengambil data.', 'error');
            });
        });

        // === 3. DELETE ===
        $(document).on('click', '.deleteBtn', function() {
            const hashid = $(this).data('id');
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Ruangan yang dihapus akan membatalkan semua riwayat peminjaman!",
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

        // Reset form saat modal ditutup
        $('#RuanganModal').on('hidden.bs.modal', function() {
            $('#ruanganForm')[0].reset();
        });
    });
</script>
@endpush