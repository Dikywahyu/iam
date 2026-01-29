<!-- View: sarpras.peminjaman-ruangan -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <h4 class="fw-semibold mb-8">Peminjaman Ruangan</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="#">Sarpras</a></li>
                        <li class="breadcrumb-item" aria-current="page">Peminjaman Ruangan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                {{-- Filter Status dan Ruangan --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="filter_ruangan" class="form-label">Filter Ruangan:</label>
                        <select id="filter_ruangan" class="form-select">
                            <option value="">Semua Ruangan</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="filter_status" class="form-label">Filter Status:</label>
                        <select id="filter_status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Menunggu Persetujuan">Menunggu Persetujuan</option>
                            <option value="Disetujui">Disetujui</option>
                            <option value="Ditolak">Ditolak</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="peminjamanRuanganTable" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Ruangan</th>
                                <th>Peminjam</th>
                                <th>Tujuan</th>
                                <th>Waktu Mulai</th>
                                <th>Waktu Selesai</th>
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

{{-- MODAL FORM PENGAJUAN / PERSETUJUAN --}}
<div class="modal fade" id="PeminjamanRuanganModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Form Pengajuan Ruangan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="peminjamanRuanganForm">
                    @csrf
                    <input type="hidden" name="id" id="peminjaman_ruangan_hashid">

                    <div class="mb-3">
                        <label for="ruangan_hashid" class="form-label">Pilih Ruangan</label>
                        <select name="ruangan_hashid" id="ruangan_hashid" class="form-select" required>
                            <option value="">Pilih Ruangan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tujuan" class="form-label">Tujuan Peminjaman</label>
                        <input type="text" name="tujuan" id="tujuan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label">Waktu Mulai</label>
                        <input type="datetime-local" name="tanggal_mulai" id="tanggal_mulai" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label">Waktu Selesai</label>
                        <input type="datetime-local" name="tanggal_selesai" id="tanggal_selesai" class="form-control" required>
                    </div>

                    <div class="mb-3" id="approval_section" style="display:none;">
                        <label for="status_persetujuan" class="form-label fw-bold text-danger">Status Persetujuan</label>
                        <select name="status_persetujuan" id="status_persetujuan" class="form-select">
                            <option value="Menunggu Persetujuan">Menunggu Persetujuan</option>
                            <option value="Disetujui">Setujui</option>
                            <option value="Ditolak">Tolak</option>
                        </select>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" form="peminjamanRuanganForm" id="btnSimpan">Ajukan</button>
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

    $(function() {
        const API_URL = '{{ url("sarpras/peminjaman-ruangan") }}';
        const RUANGAN_API = '{{ url("sarpras/ruangan") }}';

        // --- 0. Helper: Mengubah format date ke datetime-local ---
        function formatToDateTimeLocal(isoString) {
            if (!isoString) return '';
            // Memastikan formatnya YYYY-MM-DDTHH:MM
            return new Date(isoString).toISOString().slice(0, 16);
        }

        // --- 1. Inisialisasi Dropdown Ruangan ---
        function loadRuanganDropdown() {
            $.ajax({
                url: RUANGAN_API,
                type: 'GET',
                data: {
                    per_page: 9999
                },
                success: function(res) {
                    const dropdown = $('#ruangan_hashid');
                    const filterDropdown = $('#filter_ruangan');
                    dropdown.empty().append('<option value="">Pilih Ruangan</option>');
                    filterDropdown.empty().append('<option value="">Semua Ruangan</option>');

                    // Isi kedua dropdown
                    const ruanganData = res.data || res.items; // Menyesuaikan dengan format paginate atau list
                    if (ruanganData && ruanganData.length > 0) {
                        $.each(ruanganData, function(i, item) {
                            const option = `<option value="${item.hashid}">${item.nama_ruangan} (${item.kode_ruangan})</option>`;
                            dropdown.append(option);
                            filterDropdown.append(option);
                        });
                    }
                }
            });
        }

        // --- 2. Inisialisasi Datatables ---
        const table = $('#peminjamanRuanganTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: API_URL,
                dataSrc: 'data',
                data: function(d) {
                    // Kirim data filter
                    d.ruangan_hashid = $('#filter_ruangan').val();
                    d.status = $('#filter_status').val();
                },
                error: function(xhr) {
                    console.error('AJAX Error Peminjaman Ruangan:', xhr);
                    Swal.fire('Error', 'Gagal memuat data peminjaman ruangan.', 'error');
                }
            },
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'ruangan.nama_ruangan',
                    name: 'ruangan.nama_ruangan',
                    defaultContent: '-'
                },
                {
                    data: 'peminjam.name',
                    name: 'peminjam.name',
                    defaultContent: '-'
                },
                {
                    data: 'tujuan',
                    name: 'tujuan'
                },
                {
                    data: 'tanggal_mulai',
                    name: 'tanggal_mulai'
                },
                {
                    data: 'tanggal_selesai',
                    name: 'tanggal_selesai'
                },
                {
                    data: 'status_persetujuan',
                    name: 'status_persetujuan',
                    render: function(data) {
                        let badgeClass = '';
                        if (data === 'Disetujui') badgeClass = 'bg-success';
                        else if (data === 'Menunggu Persetujuan') badgeClass = 'bg-warning';
                        else if (data === 'Ditolak') badgeClass = 'bg-danger';
                        return `<span class="badge ${badgeClass}">${data}</span>`;
                    }
                },
                {
                    data: null,
                    render: function(data) {
                        let actions = '';

                        // Tombol Review/Detail untuk Petugas/Admin
                        if (USER_ROLE === 'Super Admin' || USER_ROLE === 'petugas_sarpras') {
                            let btnClass = data.status_persetujuan === 'Menunggu Persetujuan' ? 'btn-primary reviewBtn' : 'btn-info detailBtn';
                            let btnText = data.status_persetujuan === 'Menunggu Persetujuan' ? 'Review' : 'Detail';
                            actions += `<button class="btn btn-sm ${btnClass} me-1" data-id="${data.hashid}">${btnText}</button>`;
                        }

                        // Tombol Batalkan hanya untuk peminjam sendiri jika statusnya menunggu
                        if (data.user_id_peminjam === CURRENT_USER_ID && data.status_persetujuan === 'Menunggu Persetujuan') {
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
                    text: 'Ajukan Peminjaman',
                    className: 'btn btn-primary mb-2 mt-2',
                    action: function() {
                        $('#peminjamanRuanganForm')[0].reset();
                        $('#peminjaman_ruangan_hashid').val('');
                        $('#modalTitle').text('Ajukan Peminjaman Ruangan');
                        $('#btnSimpan').text('Ajukan');

                        // Mode Store
                        $('#approval_section').hide();
                        $('#ruangan_hashid, #tujuan, #tanggal_mulai, #tanggal_selesai').prop('disabled', false).attr('required', 'required');
                        $('#btnSimpan').show();

                        loadRuanganDropdown();
                        $('#PeminjamanRuanganModal').modal('show');
                    }
                }
            ]
        });

        // Event filter
        $('#filter_ruangan, #filter_status').on('change', function() {
            table.ajax.reload();
        });

        // Panggil saat halaman pertama kali load
        loadRuanganDropdown();

        // === 3. STORE & UPDATE (AJAX SUBMIT) ===
        $('#peminjamanRuanganForm').on('submit', function(e) {
            e.preventDefault();

            const hashid = $('#peminjaman_ruangan_hashid').val();
            let url = API_URL;
            let method = 'POST';

            // Ambil data dari formulir sebagai array, INI ADALAH ARRAY FINAL YANG AKAN KITA MODIFIKASI
            let finalFormData = $(this).serializeArray();

            // --- 1. MEMFORMAT DATETIME & MENGHAPUS YANG LAMA ---
            // Kita harus mengiterasi dan mengganti nilai TANGGAL di array ini
            finalFormData = finalFormData.map(field => {
                if (field.name === 'tanggal_mulai' || field.name === 'tanggal_selesai') {
                    // Konversi format: YYYY-MM-DDTHH:MM => YYYY-MM-DD HH:MM:00
                    field.value = field.value.replace('T', ' ') + ':00';
                }
                return field;
            });
            // --- AKHIR FORMAT DATETIME ---

            // --- 2. LOGIKA SPOOFING METHOD PUT ---
            if (hashid) {
                url = `${API_URL}/${hashid}`;
                // Tambahkan field _method: PUT untuk Update
                finalFormData.push({
                    name: '_method',
                    value: 'PUT'
                });
            }

            $.ajax({
                url: url,
                type: 'POST', // WAJIB POST untuk AJAX Spoofing
                data: $.param(finalFormData), // Mengirimkan ARRAY yang sudah diformat dan ada _method
                success: function(res) {
                    Swal.fire('Berhasil!', res.message, 'success');
                    $('#PeminjamanRuanganModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    console.log(xhr);
                    let errorMessage = 'Gagal memproses pengajuan/persetujuan.';

                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        // Error Validasi: Tampilkan semua pesan validasi
                        errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    } else if (xhr.status === 409) {
                        // Error Konflik Jadwal
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    Swal.fire('Gagal!', errorMessage, 'error');
                }
            });
        });

        // === 4. REVIEW / DETAIL (GET DATA) ===
        $(document).on('click', '.reviewBtn, .detailBtn', function() {
            const hashid = $(this).data('id');
            const isReview = $(this).hasClass('reviewBtn');

            $('#modalTitle').text(isReview ? 'Review Persetujuan' : 'Detail Peminjaman');
            $('#btnSimpan').text(isReview ? 'Simpan Persetujuan' : 'Tutup');

            $.get(`${API_URL}/${hashid}`, function(res) {
                const d = res;

                $('#peminjaman_ruangan_hashid').val(d.hashid);
                $('#tujuan').val(d.tujuan);

                // Format waktu untuk input datetime-local
                $('#tanggal_mulai').val(formatToDateTimeLocal(d.tanggal_mulai));
                $('#tanggal_selesai').val(formatToDateTimeLocal(d.tanggal_selesai));

                // Set Ruangan (ReadOnly)
                const ruanganNama = d.ruangan ? d.ruangan.nama_ruangan : 'Ruangan N/A';
                $('#ruangan_hashid').empty().append(`<option value="${d.ruangan.hashid}" selected>${ruanganNama}</option>`);

                // Mode Edit Input (Hanya status yang diaktifkan jika Review)
                $('#ruangan_hashid, #tujuan, #tanggal_mulai, #tanggal_selesai').prop('disabled', true);

                if (isReview && (USER_ROLE === 'Super Admin' || USER_ROLE === 'petugas_sarpras')) {
                    // Tampilkan bagian persetujuan dan aktifkan input status
                    $('#approval_section').show();
                    $('#status_persetujuan').val(d.status_persetujuan).prop('disabled', false);
                    $('#btnSimpan').show(); // Tampilkan tombol untuk submit perubahan status
                } else {
                    // Mode Detail (Semua Disabled)
                    $('#approval_section').hide();
                    $('#status_persetujuan').prop('disabled', true);
                    $('#btnSimpan').hide();
                }

                $('#PeminjamanRuanganModal').modal('show');
            }).fail(function() {
                Swal.fire('Gagal!', 'Gagal mengambil data.', 'error');
            });
        });

        // === 5. DELETE (BATALKAN PENGAJUAN) ===
        $(document).on('click', '.deleteBtn', function() {
            const hashid = $(this).data('id');
            Swal.fire({
                title: 'Yakin ingin membatalkan pengajuan?',
                text: "Pengajuan yang sudah diproses tidak bisa dibatalkan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Batalkan!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${API_URL}/${hashid}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(res) {
                            Swal.fire('Dibatalkan!', res.message, 'success');
                            table.ajax.reload();
                        },
                        error: function(xhr) {
                            const message = xhr.responseJSON ? xhr.responseJSON.message : 'Gagal membatalkan pengajuan.';
                            Swal.fire('Gagal!', message, 'error');
                        }
                    });
                }
            });
        });

        // Reset form saat modal ditutup
        $('#PeminjamanRuanganModal').on('hidden.bs.modal', function() {
            $('#peminjamanRuanganForm')[0].reset();
            // Pastikan field Ruangan dropdown aktif kembali
            $('#ruangan_hashid, #tujuan, #tanggal_mulai, #tanggal_selesai').prop('disabled', false);
            $('#approval_section').hide();
            $('#status_persetujuan').prop('disabled', false);
            $('#btnSimpan').show();
        });
    });
</script>
@endpush