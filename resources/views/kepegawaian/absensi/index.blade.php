@extends('layouts.app')

@section('title', 'Data Absensi Karyawan')

@section('content')
<div class="container-fluid">
    {{-- Breadcrumb --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Data Absensi</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">Kepegawaian</li>
                            <li class="breadcrumb-item active" aria-current="page">Absensi</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>
    
    <div id="sync-progress-container" class="mb-3 d-none">
        <div class="d-flex justify-content-between mb-1">
            <span id="sync-status-text" class="fw-semibold fs-3 text-primary">Menyiapkan sinkronisasi...</span>
            <span id="sync-counter" class="fw-semibold fs-3 text-muted">0 data ditarik</span>
        </div>
        <div class="progress" style="height: 10px;">
            <div id="sync-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h4 class="card-title mb-1">Riwayat Kehadiran & Tap Absen</h4>
                        <div class="small text-muted">
                            Last API ID tersinkron:
                            <span id="badge-last-api-id" class="badge bg-primary-subtle text-primary fw-semibold">
                                {{ $syncState->last_api_id ?? 0 }}
                            </span>
                            @if(!empty($syncState?->last_synced_at))
                                <span id="last-synced-at-text" class="ms-2">
                                    (Terakhir: {{ $syncState->last_synced_at->format('d/m/Y H:i:s') }})
                                </span>
                            @else
                                <span id="last-synced-at-text" class="ms-2"></span>
                            @endif
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button id="btn-open-import-mesin" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="ti ti-upload fs-4"></i> <span>Upload Excel/CSV Mesin</span>
                        </button>
                        <button id="btn-sync-absensi" class="btn btn-success d-flex align-items-center gap-2">
                            <i class="ti ti-refresh fs-4"></i> <span>Sinkronisasi Absensi</span>
                        </button>
                        <button id="btn-reload-table" class="btn btn-primary btn-light-info d-flex align-items-center gap-2">
                            <i class="ti ti-rotate fs-4"></i> <span class="d-none d-md-block">Reload</span>
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="absensi_table" class="table table-striped table-bordered display responsive nowrap align-middle w-100">
                        <thead>
                            <tr>
                                <th class="all">ID Absen</th>
                                <th class="min-tablet">User ID</th>
                                <th class="min-tablet">Tipe Absen</th>
                                <th class="min-tablet">Waktu Tap</th>
                                <th class="min-tablet">Status</th>
                                <th class="min-tablet">Timeline</th>
                                <th class="all">Koordinat / Wilayah</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Upload Excel/CSV Mesin Absensi --}}
<div class="modal fade" id="modal-import-mesin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="form-import-mesin" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Upload Excel/CSV Mesin Absensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih File Excel atau CSV dari Mesin</label>
                        <input type="file" name="file" id="import-mesin-file" accept=".xlsx,.csv,.txt" class="form-control" required>
                        <small class="text-muted d-block mt-1">
                            Mendukung file Excel (.xlsx) dan CSV. Kolom yang dibaca: <code>Tanggal</code>, <code>NIP</code>, <code>Scan masuk</code>, dan <code>Scan pulang</code>. Pastikan NIP sesuai dengan <strong>NIP Mesin</strong> pada Data Karyawan.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-submit-import-mesin">Upload &amp; Impor</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Inisialisasi DataTable untuk Absensi
        var table = $('#absensi_table').DataTable({
            responsive: true,
            processing: true,
            serverSide: false,
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "Semua"]
            ],
            ajax: {
                url: "{{ route('kepegawaian.absensi.data') }}",
                type: "GET",
                dataSrc: 'data'
            },
            dom: '<"d-flex flex-wrap justify-content-between align-items-center mb-3"Bf>rt<"d-flex flex-wrap justify-content-between align-items-center mt-3"ip>',
            buttons: [
                {
                    extend: 'pageLength',
                    className: 'btn btn-outline-secondary btn-sm shadow-none me-2',
                },
                {
                    extend: 'colvis',
                    text: '<i class="ti ti-layout-columns me-1"></i> Kolom',
                    className: 'btn btn-outline-secondary btn-sm shadow-none',
                }
            ],
            columns: [
                {
                    data: 'absensis_id',
                    responsivePriority: 1,
                    render: function(val) {
                        return val ? `<code>${val}</code>` : '<span class="text-muted">-</span>';
                    }
                },
                {
                    data: 'datauser_id',
                    responsivePriority: 2,
                    render: function(val) {
                        return `<span class="fw-semibold text-dark">${val || '-'}</span>`;
                    }
                },
                {
                    data: 'type_absen',
                    responsivePriority: 3,
                    render: function(val) {
                        let badgeClass = val === 'IN' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning';
                        return `<span class="badge ${badgeClass} fw-semibold">${val || 'UNKNOWN'}</span>`;
                    }
                },
                {
                    data: 'waktu_tap',
                    responsivePriority: 4,
                    render: function(val) {
                        return val ? `<i class="ti ti-clock me-1 text-muted"></i> ${val}` : '<span class="text-muted">-</span>';
                    }
                },
                {
                    data: 'status_tab',
                    responsivePriority: 5,
                    render: function(val) {
                        return val ? `<span class="badge bg-primary-subtle text-primary">${val}</span>` : '<span class="text-muted">-</span>';
                    }
                },
                {
                    data: 'time_line',
                    responsivePriority: 6,
                    render: function(val) {
                        return val || '<span class="text-muted">-</span>';
                    }
                },
                {
                    data: null,
                    responsivePriority: 2,
                    render: function(data) {
                        let wilayah = data.koordinat_wilayah ? `<br><small class="text-muted"><i class="ti ti-map-pin"></i> ${data.koordinat_wilayah}</small>` : '';
                        if (data.koordinat_latitude && data.koordinat_longitude) {
                            return `<a href="https://maps.google.com/?q=${data.koordinat_latitude},${data.koordinat_longitude}" target="_blank" class="text-decoration-none">
                                        <i class="ti ti-current-location text-info"></i> ${data.koordinat_latitude}, ${data.koordinat_longitude}
                                    </a> ${wilayah}`;
                        }
                        return wilayah || '<span class="text-muted">Tidak ada koordinat</span>';
                    }
                }
            ],
            language: {
                search: "",
                searchPlaceholder: "Cari absensi...",
                lengthMenu: "_MENU_",
            }
        });

        // Fungsi Rekursif untuk Sinkronisasi Berkelanjutan dengan Progress Bar
        function runBatchSync(totalSynced = 0) {
            $.ajax({
                url: "{{ route('kepegawaian.absensi.sync') }}",
                type: "GET",
                success: function(res) {
                    if (typeof res.last_api_id !== 'undefined') {
                        $('#badge-last-api-id').text(res.last_api_id);
                    }
                    if (res.last_synced_at) {
                        $('#last-synced-at-text').text(`(Terakhir: ${res.last_synced_at})`);
                    }

                    if (res.status === 'ongoing') {
                        let currentTotal = totalSynced + res.count;
                        $('#sync-status-text').text(res.message);
                        $('#sync-counter').text(`${currentTotal} data ditarik`);
                        
                        // Efek animasi progress bar berjalan bolak-balik karena total data server dinamis
                        let simulatedProgress = ((currentTotal % 5000) / 5000) * 100;
                        $('#sync-progress-bar').css('width', `${Math.max(simulatedProgress, 15)}%`);

                        // Jika masih ada data, panggil lagi secara rekursif batch berikutnya
                        if (res.has_more) {
                            runBatchSync(currentTotal);
                        } else {
                            finishSync(currentTotal);
                        }
                    } else {
                        finishSync(totalSynced);
                    }
                },
                error: function(xhr) {
                    $('#sync-progress-container').addClass('d-none');
                    $('#btn-sync-absensi').prop('disabled', false).html('<i class="ti ti-refresh fs-4"></i> <span>Sinkronisasi Absensi</span>');
                    Swal.fire('Gagal', 'Terjadi kesalahan saat proses sinkronisasi.', 'error');
                }
            });
        }

        function finishSync(total) {
            $('#sync-progress-bar').css('width', '100%');
            $('#sync-status-text').text('Sinkronisasi selesai!');
            
            setTimeout(() => {
                $('#sync-progress-container').addClass('d-none');
                $('#btn-sync-absensi').prop('disabled', false).html('<i class="ti ti-refresh fs-4"></i> <span>Sinkronisasi Absensi</span>');
                
                Swal.fire({
                    title: 'Berhasil!',
                    text: `Sinkronisasi selesai! Total ${total} data absensi berhasil diperbarui.`,
                    icon: 'success',
                    timer: 3000,
                    showConfirmButton: false
                });

                table.ajax.reload(null, false);
            }, 1000);
        }

        // Event Klik Tombol Sync
        $('#btn-sync-absensi').click(function() {
            let btn = $(this);
            btn.prop('disabled', true).html(`
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Menyinkronkan...
            `);

            // Munculkan progress bar
            $('#sync-progress-container').removeClass('d-none');
            $('#sync-progress-bar').css('width', '10%');
            $('#sync-status-text').text('Menghubungkan ke sistem lama...');
            $('#sync-counter').text('0 data ditarik');

            // Mulai proses batch
            runBatchSync(0);
        });

        // Tombol Reload Table Manual
        $('#btn-reload-table').on('click', function() {
            table.ajax.reload(null, false);
        });

        // Upload CSV Mesin Absensi
        $('#btn-open-import-mesin').on('click', function() {
            $('#form-import-mesin')[0].reset();
            $('#modal-import-mesin').modal('show');
        });

        $('#form-import-mesin').on('submit', function(e) {
            e.preventDefault();
            let btn = $('#btn-submit-import-mesin');
            let fd = new FormData(this);
            btn.prop('disabled', true).text('Mengimpor...');

            $.ajax({
                url: "{{ route('kepegawaian.absensi.import_mesin') }}",
                type: "POST",
                data: fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#modal-import-mesin').modal('hide');
                    let unmatchedHtml = '';
                    if (res.unmatched_nips && res.unmatched_nips.length > 0) {
                        unmatchedHtml = `<div class="mt-2 small text-start text-warning"><strong>NIP belum tertaut di Manajemen User (${res.unmatched_nips.length}):</strong><br>${res.unmatched_nips.slice(0, 10).join(', ')}${res.unmatched_nips.length > 10 ? ', ...' : ''}</div>`;
                    }
                    Swal.fire({
                        title: 'Import Selesai!',
                        html: `<p class="mb-1">${res.message}</p>${unmatchedHtml}`,
                        icon: 'success'
                    });
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal mengimpor file CSV.', 'error');
                },
                complete: function() {
                    btn.prop('disabled', false).text('Upload & Impor');
                }
            });
        });
    });
</script>
@endpush