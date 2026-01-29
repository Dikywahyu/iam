<!-- View: sarpras.pemusnahan -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <h4 class="fw-semibold mb-8">Pencatatan Pemusnahan Aset</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="#">Sarpras</a></li>
                        <li class="breadcrumb-item" aria-current="page">Pemusnahan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="pemusnahanTable" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Aset</th>
                                <th>Jenis Barang</th>
                                <th>Tgl Pemusnahan</th>
                                <th>Alasan</th>
                                <th>Dokumen</th>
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

{{-- MODAL FORM PENCATATAN PEMUSNAHAN --}}
<div class="modal fade" id="PemusnahanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Form Pencatatan Pemusnahan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="pemusnahanForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" id="pemusnahan_hashid">

                    <div class="mb-3">
                        <label for="aset_individual_hashid" class="form-label">Pilih Aset yang Dimusnahkan</label>
                        {{-- Dropdown diisi dari AsetIndividualController (Filter status=Tersedia atau Rusak Berat) --}}
                        <select name="aset_individual_hashid" id="aset_individual_hashid" class="form-select" required>
                            <option value="">Pilih Aset (Status: Tersedia/Perbaikan)</option>
                        </select>
                        <small class="text-danger">Pencatatan ini akan mengubah status aset menjadi 'Musnah'.</small>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_pemusnahan" class="form-label">Tanggal Pemusnahan</label>
                        <input type="date" name="tanggal_pemusnahan" id="tanggal_pemusnahan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="alasan" class="form-label">Alasan Pemusnahan</label>
                        <textarea name="alasan" id="alasan" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="dokumen_pendukung" class="form-label">Dokumen Pendukung (Berita Acara)</label>
                        <input type="file" name="dokumen_pendukung" id="dokumen_pendukung" class="form-control">
                        <small class="text-muted" id="current_dokumen_info"></small>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" form="pemusnahanForm" id="btnSimpan">Catat Pemusnahan</button>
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
        const BASE_URL = '{{ url("") }}';
        const API_URL = '{{ url("sarpras/pemusnahan") }}';
        const ASET_API = '{{ url("sarpras/aset-individual") }}';

        // --- Inisialisasi Dropdown Aset Individual ---
        function loadAsetDropdown() {
            // Asumsi API Aset Individual dapat menerima filter untuk aset yang layak dimusnahkan
            $.ajax({
                url: ASET_API,
                type: 'GET',
                // Kita hanya ingin mengambil aset yang statusnya 'Baik' atau 'Rusak Ringan' dan siap dimusnahkan.
                // PENTING: Anda harus menyesuaikan API Aset Individual Anda untuk mengembalikan data yang difilter.
                data: {
                    status: 'Tersedia',
                    per_page: 9999
                },
                success: function(res) {
                    const dropdown = $('#aset_individual_hashid');
                    dropdown.empty().append('<option value="">Pilih Aset Individual</option>');

                    // Pastikan Anda mendapatkan array data yang benar
                    const asetData = res.data || res.items;

                    if (asetData && asetData.length > 0) {
                        $.each(asetData, function(i, item) {
                            // Tampilkan nama aset dan kode unik/nomor seri (jika ada)
                            const nama = item.jenis_barang ? item.jenis_barang.nama_barang : 'Aset Tidak Dikenal';
                            const kode = item.kode_unik ? `(${item.kode_unik})` : '';
                            const kondisi = item.kondisi ? `(${item.kondisi})` : '';
                            dropdown.append(`<option value="${item.hashid}">${nama} ${kode} ${kondisi}</option>`);
                        });
                    } else {
                        dropdown.append('<option value="" disabled>Tidak ada aset yang aktif untuk dipilih</option>');
                    }
                }
            });
        }

        // --- Inisialisasi Datatables ---
        const table = $('#pemusnahanTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: API_URL,
                dataSrc: 'data',
                error: function(xhr) {
                    console.error('AJAX Error Pemusnahan:', xhr);
                    Swal.fire('Error', 'Gagal memuat data pemusnahan.', 'error');
                }
            },
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                // Asumsi Model Pemusnahan punya relasi ke AsetIndividual dan JenisBarang
                {
                    data: 'aset_individual.jenis_barang.nama_barang',
                    name: 'aset_individual.jenis_barang.nama_barang',
                    defaultContent: 'N/A'
                },
                {
                    data: 'aset_individual.kode_unik',
                    name: 'aset_individual.kode_unik',
                    defaultContent: '-'
                },
                {
                    data: 'tanggal_pemusnahan',
                    name: 'tanggal_pemusnahan'
                },
                {
                    data: 'alasan',
                    name: 'alasan',
                    defaultContent: '-'
                },
                {
                    data: 'dokumen_pendukung', // Dokumen (Render link)
                    name: 'dokumen_pendukung',
                    orderable: false,
                    searchable: false,
                    render: function(data) {
                        if (data) {
                            // Asumsi file diakses melalui URL publik. 
                            // Pastikan 'public/storage/' sudah disiapkan dengan symbolic link
                            const fileUrl = `${BASE_URL}/${data}`;
                            return `<a href="${fileUrl}" target="_blank" class="btn btn-sm btn-light">Lihat Dokumen</a>`;
                        }
                        return 'Tidak ada';
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        let actionButtons = '';

                        // Tombol Detail (asumsi sudah ada)
                        actionButtons += `<button class="btn btn-sm btn-info detail-btn detailBtn" data-id="${row.hashid}">Detail</button> `;

                        // --- TAMBAHKAN TOMBOL BARU INI ---
                        if (row.aset_individual.status_aset === 'Pengajuan Pemusnahan') {
                            actionButtons += `<button class="btn btn-sm btn-danger confirm-pemusnahan-btn" data-id="${row.hashid}" title="Konfirmasi Sudah Dimusnahkan">Musnahkan</button>`;
                        }
                        // ---------------------------------

                        return actionButtons;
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
                    text: 'Catat Pemusnahan',
                    className: 'btn btn-danger mb-2 mt-2',
                    action: function() {
                        $('#pemusnahanForm')[0].reset();
                        $('#pemusnahan_hashid').val('');
                        $('#modalTitle').text('Catat Pemusnahan Aset');
                        $('#btnSimpan').text('Simpan Pemusnahan');

                        $('#pemusnahanForm input, #pemusnahanForm select, #pemusnahanForm textarea').prop('disabled', false);
                        $('#btnSimpan').show();

                        loadAsetDropdown();
                        $('#PemusnahanModal').modal('show');
                    }
                }
            ]
        });

        loadAsetDropdown();

        // === 1. STORE (AJAX SUBMIT) ===
        $('#pemusnahanForm').on('submit', function(e) {
            e.preventDefault();

            // Cek apakah mode detail (tidak boleh submit)
            if ($('#pemusnahanForm input[name="id"]').val()) {
                Swal.fire('Error', 'Transaksi pemusnahan tidak dapat diubah.', 'error');
                return;
            }

            // Buat objek FormData
            const formElement = this;
            const formData = new FormData(this);

            // Ganti nama field file di frontend ('dokumen_pendukung_file') 
            // agar sesuai dengan backend ('dokumen_pendukung') jika perlu
            // Namun, karena di controller backend sudah diubah menjadi 'dokumen_pendukung_file', 
            // kita gunakan nama yang ada di form (dokumen_pendukung_file)

            // PENTING: Pastikan Anda mengirim token CSRF
            formData.append('_token', '{{ csrf_token() }}');


            $.ajax({
                url: API_URL,
                type: 'POST',
                data: formData,
                contentType: false, // JANGAN set content type
                processData: false, // JANGAN proses data
                success: function(res) {
                    Swal.fire('Berhasil!', res.message, 'success');
                    $('#PemusnahanModal').modal('hide');
                    table.ajax.reload();
                    loadAsetDropdown(); // Refresh dropdown karena 1 aset berkurang
                },
                error: function(xhr) {
                    console.log(xhr);
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = xhr.responseJSON.message || 'Gagal mencatat pemusnahan.';

                    if (errors) {
                        // Tampilkan semua error validasi
                        errorMessage = Object.values(errors).flat().join('<br>');
                    }
                    Swal.fire('Gagal!', errorMessage, 'error');
                }
            });
        });

        // === 2. SHOW (DETAIL) ===
        $(document).on('click', '.detailBtn', function() {
            const hashid = $(this).data('id');
            $('#modalTitle').text('Detail Transaksi Pemusnahan');
            $('#btnSimpan').hide();

            // Set URL Get
            $.get(`${API_URL}/${hashid}`, function(res) {
                const d = res;
                $('#pemusnahan_hashid').val(d.hashid);

                // Set Aset Individual di dropdown (Mode detail)
                const namaAset = d.aset_individual.jenis_barang ? d.aset_individual.jenis_barang.nama_barang : 'N/A';
                const kodeAset = d.aset_individual.kode_unik ? `(${d.aset_individual.kode_unik})` : '';
                $('#aset_individual_hashid').empty().append(`<option selected value="${d.aset_individual.hashid}">${namaAset} ${kodeAset} [Musnah]</option>`);

                // Isi field lainnya
                $('#tanggal_pemusnahan').val(d.tanggal_pemusnahan);
                $('#alasan').val(d.alasan);
                // Menampilkan informasi dokumen saat ini
                if (d.dokumen_pendukung) {
                    const fileUrl = `${BASE_URL}/${d.dokumen_pendukung}`;
                    $('#current_dokumen_info').html(`Dokumen: <a href="${fileUrl}" target="_blank">${d.dokumen_pendukung.split('/').pop()}</a>`);
                } else {
                    $('#current_dokumen_info').text('Tidak ada dokumen pendukung.');
                }

                // Nonaktifkan field file upload di mode detail
                $('#dokumen_pendukung_file').hide();

                // Nonaktifkan semua field input saat mode Detail
                $('#pemusnahanForm input, #pemusnahanForm select, #pemusnahanForm textarea').not('#dokumen_pendukung_file').prop('disabled', true);

                $('#PemusnahanModal').modal('show');
            }).fail(function() {
                Swal.fire('Gagal!', 'Gagal mengambil data detail pemusnahan.', 'error');
            });
        });

        $('#pemusnahanTable').on('click', '.confirm-pemusnahan-btn', function() {
            const hashid = $(this).data('id');

            Swal.fire({
                title: 'Konfirmasi Pemusnahan',
                text: "Anda yakin ingin mengkonfirmasi bahwa aset ini SUDAH dimusnahkan? Status aset akan diubah menjadi 'Musnah'.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Konfirmasi Musnahkan!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${API_URL}/confirm-destroy/${hashid}`, // Sesuaikan API_URL
                        type: 'POST', // Menggunakan POST/PUT/DELETE lebih baik daripada GET
                        data: {
                            _token: '{{ csrf_token() }}' // Kirim token CSRF
                        },
                        success: function(res) {
                            Swal.fire('Berhasil!', res.message, 'success');
                            table.ajax.reload(); // Refresh DataTables
                            loadAsetDropdown(); // Refresh dropdown aset
                        },
                        error: function(xhr) {
                            let errorMessage = xhr.responseJSON.message || 'Gagal mengkonfirmasi pemusnahan.';
                            Swal.fire('Gagal!', errorMessage, 'error');
                        }
                    });
                }
            });
        });

        // Reset form saat modal ditutup
        $('#PemusnahanModal').on('hidden.bs.modal', function() {
            $('#pemusnahanForm')[0].reset();
            // Aktifkan kembali semua field dan sembunyikan info dokumen
            $('#pemusnahanForm input, #pemusnahanForm select, #pemusnahanForm textarea').prop('disabled', false);
            $('#dokumen_pendukung_file').show(); // Tampilkan kembali input file
            $('#current_dokumen_info').empty();
            $('#pemusnahan_hashid').val(''); // Pastikan ID dikosongkan
            $('#btnSimpan').show();
            loadAsetDropdown(); // Refresh dropdown 
        });
    });
</script>
@endpush