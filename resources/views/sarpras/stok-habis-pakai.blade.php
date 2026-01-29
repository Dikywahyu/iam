<!-- View: sarpras.stok-habis-pakai -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-success-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <h4 class="fw-semibold mb-8">Inventaris Stok Habis Pakai (Consumable)</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="#">Sarpras</a></li>
                        <li class="breadcrumb-item" aria-current="page">Stok Habis Pakai</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="stokHabisPakaiTable" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Barang</th>
                                <th>Kuantitas Tersedia</th>
                                <th>Harga Rata-rata Satuan</th>
                                <th>Total Nilai Stok</th>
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

{{-- MODAL DETAIL (Untuk menampilkan detail stok, termasuk histori terakhir) --}}
<div class="modal fade" id="StokDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="stokModalTitle">Detail Stok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Nama Barang:</strong> <span id="detail_nama_barang"></span></p>
                <p><strong>Sifat Aset:</strong> <span id="detail_sifat_aset" class="badge bg-danger">Habis Pakai</span></p>
                <hr>
                <p><strong>Kuantitas Tersedia:</strong> <span id="detail_kuantitas" class="fw-bold"></span></p>
                <p><strong>Harga Rata-rata:</strong> <span id="detail_harga_rata"></span></p>
                <p><strong>Nilai Total Stok:</strong> <span id="detail_total_nilai"></span></p>
                {{-- Di sini bisa ditambahkan tabel kecil untuk histori Pengadaan/Pengeluaran Stok terakhir --}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
{{-- SweetAlert2 untuk Notifikasi --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Hanya Petugas Sarpras/Super Admin yang bisa melihat modul ini, sudah di-handle di Controller
    const API_URL = '{{ url("sarpras/stok-habis-pakai") }}';

    // --- Helper untuk format mata uang ---
    const formatRupiah = (number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(number);
    };

    $(function() {

        // --- Inisialisasi Datatables ---
        const table = $('#stokHabisPakaiTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: API_URL,
                dataSrc: 'data',
                error: function(xhr) {
                    console.error('AJAX Error Stok Habis Pakai:', xhr);
                    Swal.fire('Error', 'Gagal memuat data stok.', 'error');
                }
            },
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },

                // Jenis Barang
                {
                    data: 'jenis_barang.nama_barang',
                    name: 'jenis_barang.nama_barang',
                    defaultContent: 'N/A'
                },

                // Kuantitas Tersedia
                {
                    data: 'kuantitas_tersedia',
                    name: 'kuantitas_tersedia',
                    className: 'text-end'
                },

                // Harga Rata-rata Satuan
                {
                    data: 'harga_rata_rata',
                    name: 'harga_rata_rata',
                    className: 'text-end',
                    render: function(data) {
                        return formatRupiah(data);
                    }
                },

                // Total Nilai Stok (Dihitung di Frontend)
                {
                    data: null,
                    name: 'total_nilai',
                    className: 'text-end fw-bold',
                    render: function(data) {
                        const total = data.kuantitas_tersedia * data.harga_rata_rata;
                        return formatRupiah(total);
                    }
                },

                // Aksi
                {
                    data: null,
                    render: function(data) {
                        return `<button class="btn btn-info btn-sm detailBtn" data-id="${data.hashid}">Detail</button>`;
                    },
                    orderable: false,
                    searchable: false
                }
            ],
            dom: "lBfrtip",
            buttons: [{
                    text: 'Reload',
                    className: 'btn btn-primary mb-2 mt-2',
                    action: function(e, dt, node, config) {
                        dt.ajax.reload();
                    }
                },
                // Tombol Tambah/Edit Stok tidak diperlukan, karena diurus via modul Pengadaan/Pengeluaran.
            ]
        });

        // --- Event Handler Detail Stok ---
        $(document).on('click', '.detailBtn', function() {
            // Kita menggunakan ID (Primary Key) di sini karena Model StokHabisPakai tidak wajib Hashid
            // Pastikan Controller show() Anda menerima ID/PK.
            const stokId = $(this).data('id');

            $.get(`${API_URL}/${stokId}`, function(res) {
                const d = res;
                const totalNilai = d.kuantitas_tersedia * d.harga_rata_rata;

                $('#stokModalTitle').text(`Detail Stok: ${d.jenis_barang.nama_barang}`);
                $('#detail_nama_barang').text(d.jenis_barang.nama_barang);
                $('#detail_kuantitas').text(d.kuantitas_tersedia);
                $('#detail_harga_rata').text(formatRupiah(d.harga_rata_rata));
                $('#detail_total_nilai').text(formatRupiah(totalNilai));

                $('#StokDetailModal').modal('show');
            }).fail(function() {
                Swal.fire('Gagal!', 'Gagal mengambil data detail stok.', 'error');
            });
        });
    });
</script>
@endpush