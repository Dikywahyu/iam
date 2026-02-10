<!-- View: feeder.referensi -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">

        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">{{ $title ?? 'Dashboar' }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a class="text-muted text-decoration-none" href="#">Home</a>
                                </li>
                                <li class="breadcrumb-item" aria-current="page">{{ $title ?? 'Dashboar' }}</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-3">
                        <div class="text-center mb-n5">
                            <img src="{{ asset('adm/assets/images/breadcrumb/ChatBc.png') }}" alt="modernize-img" class="img-fluid mb-n4" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
    $act = [
    [
    'value' => 'getaktivitasmengajardosen',
    'label' => 'Aktivitas Mengajar Dosen',
    ],
    [
    'value' => 'getdosenpembimbing',
    'label' => 'Dosen Pembimbing',
    ],
    [
    'value' => 'getdosenpengajarkelaskuliah',
    'label' => 'Dosen Pengajar Kelas Kuliah',
    ],
    [
    'value' => 'getmahasiswabimbingandosen',
    'label' => 'Mahasiswa Bimbingan Dosen',
    ],
    [
    'value' => 'detailpenugasandosen',
    'label' => 'Detail Penugasan Dosen',
    ],
    [
    'value' => 'getriwayatfungsionaldosen',
    'label' => 'Riwayat Fungsional Dosen',
    ],
    [
    'value' => 'getriwayatpangkatdosen',
    'label' => 'Riwayat Pangkat Dosen',
    ],
    [
    'value' => 'getriwayatpendidikandosen',
    'label' => 'Riwayat Pendidikan Dosen',
    ],
    [
    'value' => 'getriwayatsertifikasidosen',
    'label' => 'Riwayat Sertifikasi Dosen',
    ],
    [
    'value' => 'getriwayatpenelitiandosen',
    'label' => 'Riwayat Penelitian Dosen',
    ],
    [
    'value' => 'getagama',
    'label' => 'Agama',
    ],
    [
    'value' => 'getalattransportasi',
    'label' => 'Alat Transportasi',
    ],
    [
    'value' => 'getallpt',
    'label' => 'All Pt',
    ],
    [
    'value' => 'getbentukpendidikan',
    'label' => 'Bentuk Pendidikan',
    ],
    [
    'value' => 'getikatankerjasdm',
    'label' => 'Ikatan Kerja Sdm',
    ],
    [
    'value' => 'getjabfung',
    'label' => 'Jab Fung',
    ],
    [
    'value' => 'getjalurmasuk',
    'label' => 'Jalur Masuk',
    ],
    [
    'value' => 'getjenisevaluasi',
    'label' => 'Jenis Evaluasi',
    ],
    [
    'value' => 'getjeniskeluar',
    'label' => 'Jenis Keluar',
    ],
    [
    'value' => 'getjenispendaftaran',
    'label' => 'Jenis Pendaftaran',
    ],
    [
    'value' => 'getjenisprestasi',
    'label' => 'Jenis Prestasi',
    ],
    [
    'value' => 'getjenissertifikasi',
    'label' => 'Jenis Sertifikasi',
    ],
    [
    'value' => 'getjenissms',
    'label' => 'Jenis Sms',
    ],
    [
    'value' => 'getjenissubstansi',
    'label' => 'Jenis Substansi',
    ],
    [
    'value' => 'getjenistinggal',
    'label' => 'Jenis Tinggal',
    ],
    [
    'value' => 'getjenjangpendidikan',
    'label' => 'Jenjang Pendidikan',
    ],
    [
    'value' => 'getkategorikegiatan',
    'label' => 'Kategori Kegiatan',
    ],
    [
    'value' => 'getlembagapangkat',
    'label' => 'Lembaga Pangkat',
    ],
    [
    'value' => 'getlevelwilayah',
    'label' => 'Level Wilayah',
    ],
    [
    'value' => 'getnegara',
    'label' => 'Negara',
    ],
    [
    'value' => 'getpangkatgolongan',
    'label' => 'Pangkat Golongan',
    ],
    [
    'value' => 'getpekerjaan',
    'label' => 'Pekerjaan',
    ],
    [
    'value' => 'getpembiayaan',
    'label' => 'Pembiayaan',
    ],
    [
    'value' => 'getpenghasilan',
    'label' => 'Penghasilan',
    ],
    [
    'value' => 'getperiode',
    'label' => 'Periode',
    ],
    [
    'value' => 'getsemester',
    'label' => 'Semester',
    ],
    [
    'value' => 'getstatuskeaktifanpegawai',
    'label' => 'Status Keaktifan Pegawai',
    ],
    [
    'value' => 'getstatuskepegawaian',
    'label' => 'Status Kepegawaian',
    ],
    [
    'value' => 'getstatusmahasiswa',
    'label' => 'Status Mahasiswa',
    ],
    [
    'value' => 'gettahunajar',
    'label' => 'Tahun Ajar',
    ],
    [
    'value' => 'gettingkatprestasi',
    'label' => 'Tingkat Prestasi',
    ],
    [
    'value' => 'getwilayah',
    'label' => 'Wilayah',
    ],
    [
    'value' => 'getallprodi',
    'label' => 'All Prodi',
    ],
    [
    'value' => 'getkebutuhankhusus',
    'label' => 'Kebutuhan Khusus',
    ],
    [
    'value' => 'getkrsmahasiswa',
    'label' => 'KRS Mahasiswa',
    ],
    [
    'value' => 'getlistaktivitasmahasiswa',
    'label' => 'List Aktivitas Mahasiswa',
    ],
    [
    'value' => 'getlistanggotaaktivitasmahasiswa',
    'label' => 'List Anggota Aktivitas Mahasiswa',
    ],
    [
    'value' => 'getlistbimbingmahasiswa',
    'label' => 'List Bimbing Mahasiswa',
    ],
    [
    'value' => 'getlistmahasiswalulusdo',
    'label' => 'List Mahasiswa Lulus DO',
    ],
    [
    'value' => 'getprestasimahasiswa',
    'label' => 'Prestasi Mahasiswa',
    ],
    [
    'value' => 'getlistujimahasiswa',
    'label' => 'List Uji Mahasiswa',
    ],
    [
    'value' => 'getriwayatpendidikanmahasiswa',
    'label' => 'Riwayat Pendidikan Mahasiswa',
    ],
    [
    'value' => 'gettranskripmahasiswa',
    'label' => 'Transkrip Mahasiswa',
    ],
    [
    'value' => 'getkelaskuliah',
    'label' => 'Kelas Kuliah',
    ],
    [
    'value' => 'getkomponenevaluasikelas',
    'label' => 'Kompon Enevaluasi Kelas',
    ],
    [
    'value' => 'getlistperkuliahanmahasiswa',
    'label' => 'List Perkuliahan Mahasiswa',
    ],
    [
    'value' => 'getpeserkelaskuliah',
    'label' => 'Peserta Kelas Kuliah',
    ],
    [
    'value' => 'getlistkurikulum',
    'label' => 'List Kurikulum',
    ],
    [
    'value' => 'getlistmataKuliah',
    'label' => 'List Mata Kuliah',
    ],
    [
    'value' => 'getmatkulkurikulum',
    'label' => 'Matkul Kurikulum',
    ],
    [
    'value' => 'getperiodeperkuliahan',
    'label' => 'Periode Perkuliahan',
    ],
    [
    'value' => 'getjenisaktivitasmahasiswa',
    'label' => 'Jenis Aktivitas Mahasiswa',
    ],
    ];
    @endphp

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dataPermission" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ACT</th>
                                <th>Status</th>
                                <th>Sinkron</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($act as $actValue => $a)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $a['label'] }}</td>
                                <td><span class="mb-1 badge rounded-pill text-bg-danger">Belum Sinkron</span></td>
                                <td>
                                    <button type="button" class="btn btn-rounded btn-primary" value="{{ $a['value'] }}">
                                        Sinkron
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
    $(document).ready(function() {

        var table = $('#dataPermission').DataTable({
            responsive: true,
            buttons: [{
                className: 'buttons-reload m-2',
                text: 'Reload',
                action: function(e, dt, node, config) {
                    table.ajax.reload();
                }
            }, {
                className: 'buttons-sinc-all m-2',
                text: 'Sinc ALL',
                action: function(e, dt, node, config) {
                    sincAllActions(dt);
                }
            }],

            responsive: true,
            autoWidth: false,
            dom: "lBfrtip", // urutan: length menu → buttons → filter → ...
            pageLength: 70,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"],
            ],
        });

        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print").addClass("btn btn-primary me-1 mt-2 mb-2");


        $('#dataPermission').on('click', '.btn-primary', function() {
            var actionValue = $(this).val(); // Ambil nilai 'value' dari tombol (contoh: 'getallprodi')
            var $button = $(this); // Simpan referensi tombol
            var $row = $button.closest('tr'); // Dapatkan baris tabel
            var $statusCell = $row.find('td:eq(2)'); // Sel Status (kolom ke-3, indeks 2)

            // 1. Tampilkan loading dan nonaktifkan tombol
            $button.prop('disabled', true).text('Memproses...');
            $statusCell.html('<span class="mb-1 badge rounded-pill text-bg-warning">Mengambil Data...</span>');

            // 2. Tentukan URL AJAX
            // URL Anda adalah '/campus/' + actionValue (contoh: '/campus/getallprodi')
            var ajaxUrl = '/campus/' + actionValue;

            // 3. Panggil AJAX
            $.ajax({
                url: ajaxUrl,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    console.log('Respons dari ' + ajaxUrl + ':', res);

                    if (res.error_code == 0) {
                        // SUKSES
                        Swal.fire({
                            icon: "success",
                            title: res.error_desc || "Sinkronisasi " + actionValue + " Berhasil!",
                            showConfirmButton: false,
                            timer: 2000
                        });
                        // Perbarui status di baris tabel menjadi SUKSES
                        $statusCell.html('<span class="mb-1 badge rounded-pill text-bg-success">Sinkron Berhasil</span>');
                    } else {
                        // ERROR (dari API Feeder)
                        Swal.fire({
                            icon: "error",
                            title: "Gagal Sinkronisasi!",
                            text: res.error_desc || "Terjadi kesalahan pada data Feeder.",
                        });
                        // Perbarui status di baris tabel menjadi GAGAL
                        $statusCell.html('<span class="mb-1 badge rounded-pill text-bg-danger">Sinkron Gagal</span>');
                    }
                },
                error: function(xhr, status, error) {
                    // ERROR (dari HTTP/Jaringan/Server)
                    console.error("AJAX Error:", status, error, xhr.responseText);
                    Swal.fire({
                        icon: "error",
                        title: "Kesalahan Server!",
                        text: "Gagal menghubungi server atau terjadi Error HTTP.",
                    });
                    // Perbarui status di baris tabel menjadi GAGAL
                    $statusCell.html('<span class="mb-1 badge rounded-pill text-bg-danger">Error Server</span>');
                },
                complete: function() {
                    // 4. Setelah selesai (baik sukses maupun gagal), aktifkan kembali tombol
                    $button.prop('disabled', false).text('Sinkron');
                    // Opsi: Jika perlu, Anda bisa memanggil table.ajax.reload() di sini
                }
            });
        });

        // =======================================================
        // FUNGSI UTAMA UNTUK SINKRONISASI SATU PER SATU
        // =======================================================

        // Fungsi AJAX untuk memproses satu item sinkron
        function processSyncItem(actionValue, $button, $statusCell) {
            return new Promise((resolve) => {
                // 1. Tampilkan loading dan nonaktifkan tombol
                $button.prop('disabled', true).text('Memproses...');
                $statusCell.html('<span class="mb-1 badge rounded-pill text-bg-warning">Mengambil Data...</span>');

                var ajaxUrl = '/campus/' + actionValue;

                $.ajax({
                    url: ajaxUrl,
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        if (res.error_code == 0) {
                            $statusCell.html('<span class="mb-1 badge rounded-pill text-bg-success">Sinkron Berhasil</span>');
                        } else {
                            // Jika gagal, tambahkan notifikasi error spesifik
                            $statusCell.html('<span class="mb-1 badge rounded-pill text-bg-danger">Sinkron Gagal</span>');
                            console.error("Sinkronisasi Gagal untuk " + actionValue + ": " + (res.error_desc || "Kesalahan tak terduga."));
                        }
                    },
                    error: function(xhr) {
                        $statusCell.html('<span class="mb-1 badge rounded-pill text-bg-danger">Error Server</span>');
                        console.error("Error Server untuk " + actionValue + ": " + xhr.statusText);
                    },
                    complete: function() {
                        // Aktifkan kembali tombol setelah proses selesai (untuk tombol individual)
                        $button.prop('disabled', false).text('Sinkron');
                        resolve(); // Selesaikan Promise, memungkinkan iterasi berikutnya
                    }
                });
            });
        }

        // Fungsi asinkron untuk mengelola sinkronisasi semua tombol
        async function sincAllActions(dataTableInstance) {
            const $sincAllButton = $('.buttons-sinc-all');

            // 1. Dapatkan semua tombol 'Sinkron' yang ada di tabel
            // Menggunakan dataTableInstance.rows({page: 'current'}).nodes() jika hanya ingin halaman saat ini, 
            // atau .rows().nodes() jika ingin semua data yang ditampilkan (setelah filter/search)
            // Dalam kasus ini, kita akan mencari di seluruh tbody
            const $syncButtons = $('#dataPermission tbody .btn-primary');

            if ($syncButtons.length === 0) {
                Swal.fire('Info', 'Tidak ada aksi sinkron yang ditemukan di tabel.', 'info');
                return;
            }

            $sincAllButton.prop('disabled', true).text('Sinkronisasi Semua...');

            Swal.fire('Memulai', 'Memulai sinkronisasi ' + $syncButtons.length + ' aksi satu per satu. Mohon tunggu...', 'info');

            // 2. Iterasi dan proses setiap tombol secara berurutan
            for (const button of $syncButtons) {
                const $button = $(button);
                const actionValue = $button.val();
                const $row = $button.closest('tr');
                const $statusCell = $row.find('td:eq(2)');

                // Menunggu hingga proses item saat ini selesai
                await processSyncItem(actionValue, $button, $statusCell);
            }

            // 3. Selesai
            $sincAllButton.prop('disabled', false).text('Sinc ALL');
            Swal.fire('Selesai', 'Semua aksi sinkronisasi telah selesai diproses.', 'success');

            // Opsi: Reload DataTables setelah semua proses selesai
            // dataTableInstance.ajax.reload(); 
        }
    });
</script>
@endpush



@endsection