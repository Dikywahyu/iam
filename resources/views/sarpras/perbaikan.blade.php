<!-- View: sarpras.perbaikan -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <h4 class="fw-semibold mb-8">Permintaan Perbaikan Aset</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="#">Sarpras</a></li>
                        <li class="breadcrumb-item" aria-current="page">Perbaikan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                {{-- Filter Status Perbaikan --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="filter_status" class="form-label">Filter Status:</label>
                        <select id="filter_status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Baru">Baru</option>
                            <option value="Diproses">Diproses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="perbaikanTable" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Aset</th>
                                <th>Pelapor</th>
                                <th>Tgl Lapor</th>
                                <th>Deskripsi Kerusakan</th>
                                <th>Status</th>
                                <th>Biaya</th>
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

{{-- MODAL FORM PELAPORAN / PENYELESAIAN --}}
<div class="modal fade" id="PerbaikanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Form Laporan Kerusakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="perbaikanForm">
                    @csrf
                    <input type="hidden" name="id" id="perbaikan_hashid">
                    <input type="hidden" name="action_type" id="action_type"> {{-- STORE atau COMPLETE --}}

                    <div class="mb-3">
                        <label for="aset_individual_hashid" class="form-label">Pilih Aset yang Rusak</label>
                        {{-- Dropdown diisi dari AsetIndividualController (Aset yang belum Musnah) --}}
                        <select name="aset_individual_hashid" id="aset_individual_hashid" class="form-select" required>
                            <option value="">Pilih Aset</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi_kerusakan" class="form-label">Deskripsi Kerusakan</label>
                        <textarea name="deskripsi_kerusakan" id="deskripsi_kerusakan" class="form-control" rows="4" required></textarea>
                    </div>

                    {{-- Bagian ini hanya muncul saat Petugas Sarpras mencatat penyelesaian --}}
                    <div id="penyelesaian_section" style="display:none;">
                        <hr>
                        <h6 class="fw-bold text-primary">Penyelesaian (Hanya Petugas)</h6>

                        <div class="mb-3">
                            <label for="biaya" class="form-label">Total Biaya Perbaikan (Rp.)</label>
                            <input type="number" name="biaya" id="biaya" class="form-control" min="0">
                        </div>

                        <div class="mb-3">
                            <label for="kondisi_aset_setelah" class="form-label">Kondisi Aset Setelah Perbaikan</label>
                            <select name="kondisi_aset_setelah" id="kondisi_aset_setelah" class="form-select">
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                            </select>
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" form="perbaikanForm" id="btnSimpan">Ajukan Laporan</button>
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
        const API_URL = '{{ url("sarpras/perbaikan") }}';
        const ASET_API = '{{ url("sarpras/aset-individual") }}';

        // --- Inisialisasi Dropdown Aset (yang belum Musnah) ---
        function loadAsetDropdown() {
            $.ajax({
                url: ASET_API,
                type: 'GET',
                data: {
                    // per_page: 9999
                },
                success: function(res) {
                    const dropdown = $('#aset_individual_hashid');
                    dropdown.empty().append('<option value="">Pilih Aset yang Bermasalah</option>');
                    $.each(res.data, function(i, item) {
                        if (item.status_aset !== 'Musnah' && item.kondisi !== 'Baik') {
                            dropdown.append(`<option value="${item.hashid}">${item.kode_unik} - ${item.jenis_barang.nama_barang} (Status: ${item.kondisi})</option>`);
                        }
                    });
                }
            });
        }

        // --- Inisialisasi Datatables ---
        const table = $('#perbaikanTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: API_URL,
                data: function(d) {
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
                    data: 'aset_individual.kode_unik',
                    name: 'aset_individual.kode_unik'
                },
                {
                    data: 'pelapor.name',
                    name: 'pelapor.name',
                    defaultContent: '-'
                },
                {
                    data: 'tanggal_permintaan',
                    name: 'tanggal_permintaan'
                },
                {
                    data: 'deskripsi_kerusakan',
                    name: 'deskripsi_kerusakan'
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function(data) {
                        let badgeClass = '';
                        if (data === 'Baru') badgeClass = 'bg-warning';
                        else if (data === 'Diproses') badgeClass = 'bg-info';
                        else if (data === 'Selesai') badgeClass = 'bg-success';
                        return `<span class="badge ${badgeClass}">${data}</span>`;
                    }
                },
                {
                    data: 'biaya',
                    name: 'biaya',
                    render: function(data) {
                        return data > 0 ? new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0
                        }).format(data) : 'N/A';
                    }
                },
                {
                    data: null,
                    render: function(data) {
                        let actions = '';

                        if ((USER_ROLE === 'Super Admin' || USER_ROLE === 'petugas_sarpras') && data.status !== 'Selesai') {
                            actions += `<button class="btn btn-success btn-sm completeBtn" data-id="${data.hashid}">Selesaikan</button>`;
                        } else {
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
                    text: 'Laporkan Kerusakan',
                    className: 'btn btn-primary mb-2 mt-2',
                    action: function() {
                        $('#perbaikanForm')[0].reset();
                        $('#perbaikan_hashid').val('');
                        $('#action_type').val('STORE');
                        $('#modalTitle').text('Ajukan Laporan Kerusakan');
                        $('#btnSimpan').text('Ajukan Laporan');
                        $('#penyelesaian_section').hide(); // Sembunyikan bagian penyelesaian
                        $('#aset_individual_hashid, #deskripsi_kerusakan').prop('disabled', false); // Aktifkan input

                        loadAsetDropdown();
                        $('#PerbaikanModal').modal('show');
                    }
                }
            ]
        });

        $('#filter_status').on('change', function() {
            table.ajax.reload();
        });
        loadAsetDropdown();

        // === 1. STORE & UPDATE (AJAX SUBMIT) ===
        $('#perbaikanForm').on('submit', function(e) {
            e.preventDefault();

            const hashid = $('#perbaikan_hashid').val();
            const actionType = $('#action_type').val();

            let url = API_URL;
            let method = 'POST';

            if (actionType === 'COMPLETE') {
                url = `${API_URL}/${hashid}`;
                method = 'PUT';
            }

            const formData = $(this).serializeArray();

            if (method === 'PUT') {
                formData.push({
                    name: '_method',
                    value: 'PUT'
                });
                // Hapus field yang tidak relevan saat update (misalnya aset_individual_hashid, deskripsi)
                // Hanya kirim biaya dan kondisi setelah perbaikan
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: $.param(formData),
                success: function(res) {
                    Swal.fire('Berhasil!', res.message, 'success');
                    $('#PerbaikanModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    const message = xhr.responseJSON.message || 'Gagal memproses laporan.';
                    Swal.fire('Gagal!', message, 'error');
                }
            });
        });

        // === 2. PENYELESAIAN PERBAIKAN (COMPLETE) ===
        $(document).on('click', '.completeBtn', function() {
            // Otorisasi sudah dilakukan di Controller, di sini hanya tampilan
            const hashid = $(this).data('id');

            $('#action_type').val('COMPLETE');
            $('#modalTitle').text('Selesaikan Perbaikan');
            $('#btnSimpan').text('Selesaikan');

            $.get(`${API_URL}/${hashid}`, function(res) {
                const d = res;

                $('#perbaikan_hashid').val(d.hashid);

                // Tampilkan aset (ReadOnly)
                $('#aset_individual_hashid').empty().append(`<option value="${d.aset_individual.hashid}" selected>${d.aset_individual.kode_unik} - ${d.aset_individual.jenis_barang.nama_barang}</option>`);

                $('#deskripsi_kerusakan').val(d.deskripsi_kerusakan);
                $('#biaya').val(d.biaya || 0);

                // Nonaktifkan field pelaporan
                $('#aset_individual_hashid, #deskripsi_kerusakan').prop('disabled', true);

                // Tampilkan bagian penyelesaian dan aktifkan fieldnya
                $('#penyelesaian_section').show();
                $('#biaya, #kondisi_aset_setelah').prop('disabled', false);

                $('#PerbaikanModal').modal('show');
            }).fail(function() {
                Swal.fire('Gagal!', 'Gagal mengambil data perbaikan.', 'error');
            });
        });

        // === 3. DETAIL ===
        // --- 3. DETAIL LAPORAN PERBAIKAN ---
        $(document).on('click', '.detailBtn', function() {
            const hashid = $(this).data('id');

            // Set tampilan modal
            $('#action_type').val('DETAIL');
            $('#modalTitle').text('Detail Laporan Perbaikan');
            $('#btnSimpan').hide(); // Sembunyikan tombol Simpan/Selesaikan

            $.get(`${API_URL}/${hashid}`, function(res) {
                const d = res;

                // 1. Isi Data Pelaporan
                $('#perbaikan_hashid').val(d.hashid);
                $('#deskripsi_kerusakan').val(d.deskripsi_kerusakan);

                // Set Aset Individual (ReadOnly)
                const asetNama = d.aset_individual.jenis_barang ? d.aset_individual.jenis_barang.nama_barang : 'N/A';
                const asetKode = d.aset_individual.kode_unik || 'N/A';
                $('#aset_individual_hashid').empty().append(
                    `<option value="${d.aset_individual.hashid}" selected>${asetKode} - ${asetNama} (Kondisi Awal: ${d.aset_individual.kondisi})</option>`
                );

                // 2. Isi Data Penyelesaian (jika sudah ada)
                // Gunakan nilai default jika null
                $('#biaya').val(d.biaya || 0);

                // Set kondisi setelah perbaikan (hanya untuk tampilan)
                const kondisiSetelah = d.status === 'Selesai' ? d.aset_individual.kondisi : 'Belum Tersedia';
                $('#kondisi_aset_setelah').empty().append(
                    `<option selected>${kondisiSetelah}</option>`
                );

                // 3. Nonaktifkan semua field dan tampilkan bagian penyelesaian
                $('#aset_individual_hashid, #deskripsi_kerusakan').prop('disabled', true);

                $('#penyelesaian_section').show();
                $('#biaya, #kondisi_aset_setelah').prop('disabled', true); // Nonaktifkan field penyelesaian

                $('#PerbaikanModal').modal('show');
            }).fail(function() {
                Swal.fire('Gagal!', 'Gagal mengambil data detail perbaikan.', 'error');
            });
        });

        // Reset form saat modal ditutup
        $('#PerbaikanModal').on('hidden.bs.modal', function() {
            $('#perbaikanForm')[0].reset();
            $('#perbaikanForm input, #perbaikanForm textarea, #perbaikanForm select').prop('disabled', false);
            $('#penyelesaian_section').hide();
            $('#btnSimpan').show();
        });
    });
</script>
@endpush