<!-- View: feeder.mahasiswa -->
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

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">

                    <div class="col-md-3">
                        <label>Status</label>
                        <select id="filterStatus" class="form-select mt-1">
                            <option value="">Semua</option>
                            <option value="A">Aktif</option>
                            <option value="N">Non-Aktif</option>
                            <option value="C">Cuti</option>
                            <option value="G">Sedang Double Degree</option>
                            <option value="M">Kampus Merdeka</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Prodi</label>
                        <select id="filterProdi" class="form-select mt-1">
                            <option value="">Semua</option>
                            <option value="insidental">Insidental</option>
                            <option value="rutin">Rutin</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Semester Masuk</label>
                        <select id="filterSemester" class="form-select mt-1">
                            <option value="">Semua</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button id="resetFilter" class="btn btn-secondary w-100">Reset</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="dataPermission" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Aksi</th>
                                <th>nama_mahasiswa</th>
                                <th>nipd</th>
                                <th>prodi</th>
                                <th>jenis_kelamin</th>
                                <th>tempat_lahir</th>
                                <th>tanggal_lahir</th>
                                <th>id_mahasiswa</th>
                                <th>nama_agama</th>
                                <th>nik</th>
                                <th>nisn</th>
                                <th>npwp</th>
                                <th>kewarganegaraan</th>
                                <th>jalan</th>
                                <th>dusun</th>
                                <th>rt</th>
                                <th>rw</th>
                                <th>kelurahan</th>
                                <th>kode_pos</th>
                                <th>nama_wilayah</th>
                                <th>nama_jenis_tinggal</th>
                                <th>nama_alat_transportasi</th>
                                <th>telepon</th>
                                <th>handphone</th>
                                <th>email</th>
                                <th>penerima_kps</th>
                                <th>nomor_kps</th>
                                <th>nik_ayah</th>
                                <th>nama_ayah</th>
                                <th>tanggal_lahir_ayah</th>
                                <th>nama_pendidikan_ayah</th>
                                <th>nama_pekerjaan_ayah</th>
                                <th>nama_penghasilan_ayah</th>
                                <th>nama_ibu_kandung</th>
                                <th>tanggal_lahir_ibu</th>
                                <th>nama_pendidikan_ibu</th>
                                <th>nama_pekerjaan_ibu</th>
                                <th>nama_penghasilan_ibu</th>
                                <th>nama_wali</th>
                                <th>tanggal_lahir_wali</th>
                                <th>nama_pendidikan_wali</th>
                                <th>nama_pekerjaan_wali</th>
                                <th>nama_penghasilan_wali</th>
                                <th>nama_kebutuhan_khusus_mahasiswa</th>
                                <th>nama_kebutuhan_khusus_ayah</th>
                                <th>nama_kebutuhan_khusus_ibu</th>
                                <th>ipk</th>
                                <th>total_sks</th>
                                <th>nim</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
    $(document).ready(function() {


        function loadProdi() {
            var url = "/campus/prodipt";

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (Array.isArray(response.data)) {
                        var $select = $('#filterProdi');
                        $select.find('option:not(:first)').remove();
                        $.each(response.data, function(index, prodi) {
                            $select.append(
                                $('<option>', {
                                    value: prodi.id_prodi,
                                    text: prodi.nama_program_studi
                                })
                            );
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error loading semesters:");
                }
            });
        }

        loadProdi();

        function loadperiodes() {
            var url = '{{ route("mahasiswapt.index") }}';

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (Array.isArray(response.periodes)) {
                        var $select = $('#filterSemester');
                        $select.find('option:not(:first)').remove();
                        $.each(response.periodes, function(index, item) {
                            if (item.id_periode) {
                                // Cek apakah relasi periode ada, jika tidak tampilkan ID saja sebagai fallback
                                let namaPeriode = item.periode ? item.periode.periode_pelaporan : item.id_periode;

                                // Opsional: Jika ingin format "20231 - Ganjil 2023"
                                // let namaPeriode = item.periode ? item.id_periode + ' - ' + item.periode.nama_program_studi : item.id_periode;

                                $select.append(
                                    $('<option>', {
                                        value: item.id_periode,
                                        text: namaPeriode
                                    })
                                );
                            }
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error loading semesters:");
                }
            });
        }

        loadperiodes();

        $('#filterStatus, #filterProdi, #filterSemester ').on('change', function() {
            table.ajax.reload();
        });

        $('#resetFilter').on('click', function() {
            $('#filterStatus, #filterProdi, #filterSemester ').val('');
            table.ajax.reload();
        });

        var table = $('#dataPermission').DataTable({
            responsive: true,
            ajax: {
                url: '{{ route("mahasiswapt.index") }}',
                dataSrc: 'data',
                data: function(d) {
                    d.id_status_mahasiswa = $('#filterStatus').val();
                    d.id_prodi = $('#filterProdi').val();
                    d.id_periode = $('#filterSemester').val();
                }
            },
            buttons: ["copy", "csv", "excel", "pdf", "print", {
                className: 'buttons-reload',
                text: 'Reload',
                action: function(e, dt, node, config) {
                    table.ajax.reload();
                }
            }, {
                className: 'buttons-tambah',
                text: 'Feeder',
                action: function(e, dt, node, config) {
                    Swal.fire({
                        title: 'Sedang Mengambil Data...',
                        text: 'Harap tunggu, proses ini sedang menghubungkan ke server feeder.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading(); // Menampilkan spinner loading
                        }
                    });
                    $.get(`/campus/getmahasiswa`, function(res) {
                        console.log(res)
                        if (res.error_code == 0) {
                            Swal.fire({
                                icon: "success",
                                title: "Data berhasil di dapat",
                                showConfirmButton: false,
                                timer: 1500
                            });
                            table.ajax.reload();
                        } else {
                            Swal.fire({
                                type: "error",
                                title: "Oops...",
                                text: res.error_desc,
                                footer: "<a href>Why do I have this issue?</a>",
                            });
                        }
                    }).fail(function(xhr, status, error) {
                        // --- INI BAGIAN LOG ERROR NYA ---
                        console.error("AJAX Failed!");
                        console.error("Status:", status);
                        console.error("Error Detail:", error);
                        console.log("Full Response:", xhr.responseText); // Melihat pesan error dari Laravel (jika ada)

                        Swal.fire({
                            icon: "error",
                            title: "Koneksi Gagal",
                            text: "Terjadi kesalahan sistem atau timeout saat menghubungi server.",
                        });
                    });
                }
            }, {
                className: 'buttons-tambah',
                text: 'Nilai',
                action: function(e, dt, node, config) {
                    Swal.fire({
                        title: 'Sedang Mengambil Data...',
                        text: 'Harap tunggu, proses ini sedang menghubungkan ke server feeder.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading(); // Menampilkan spinner loading
                        }
                    });
                    $.get(`/campus/getnilai`, function(res) {
                        console.log(res)
                        if (res.error_code == 0) {
                            Swal.fire({
                                icon: "success",
                                title: "Data berhasil di dapat",
                                showConfirmButton: false,
                                timer: 1500
                            });
                            table.ajax.reload();
                        } else {
                            Swal.fire({
                                type: "error",
                                title: "Oops...",
                                text: res.error_desc,
                                footer: "<a href>Why do I have this issue?</a>",
                            });
                        }
                    }).fail(function(xhr, status, error) {
                        // --- INI BAGIAN LOG ERROR NYA ---
                        console.error("AJAX Failed!");
                        console.error("Status:", status);
                        console.error("Error Detail:", error);
                        console.log("Full Response:", xhr.responseText); // Melihat pesan error dari Laravel (jika ada)

                        Swal.fire({
                            icon: "error",
                            title: "Koneksi Gagal",
                            text: "Terjadi kesalahan sistem atau timeout saat menghubungi server.",
                        });
                    });
                }
            }],
            columns: [{
                    // Kolom baru untuk Nomor Urut (No.)
                    data: null, // Beritahu DataTables bahwa kolom ini tidak mengambil data dari sumber (JSON)
                    name: 'No',
                    orderable: false, // Nonaktifkan pengurutan pada kolom ini
                    searchable: false, // Nonaktifkan pencarian pada kolom ini
                    title: 'No.',
                    render: function(data, type, row, meta) {
                        // Fungsi render akan menampilkan nomor urut baris
                        // meta.row adalah indeks baris (0-based)
                        // meta.settings._iDisplayStart adalah indeks awal halaman saat ini
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },

                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                           <div class="d-flex gap-2">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button id="btnAkademik" type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa fa-graduation-cap"></i> Akademik
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnAkademik">
                                        <a class="dropdown-item" target="_blank" href="krs/${row.id_mahasiswa}">KRS</a>
                                        <a class="dropdown-item" target="_blank" href="khs/${row.id_mahasiswa}">KHS</a>
                                        <a class="dropdown-item" target="_blank" href="transkrip/${row.id_mahasiswa}">Transkrip</a>
                                    </div>
                                </div>

                                <div class="btn-group btn-group-sm" role="group">
                                    <button id="btnAdmin" type="button" class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa fa-check-circle"></i> Admin
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnAdmin">
                                        <a class="dropdown-item" target="_blank" href="pembayaran/${row.id_mahasiswa}">Keuangan</a>
                                        <a class="dropdown-item" target="_blank" href="status-aktif/${row.id_mahasiswa}">Srt. Aktif</a>
                                    </div>
                                </div>

                                <div class="btn-group btn-group-sm" role="group">
                                    <button id="btnLainnya" type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnLainnya">
                                        <a class="dropdown-item" target="_blank" href="prestasi/${row.id_mahasiswa}">Prestasi</a>
                                        <a class="dropdown-item" target="_blank" href="ktm/${row.id_mahasiswa}">Cetak KTM</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item text-primary" href="bimbingan/${row.id_mahasiswa}">Log Bimbingan</a>
                                    </div>
                                </div>
                            </div>
                        `;
                    },
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'nama_mahasiswa'
                },
                {
                    data: 'nipd'
                },
                {
                    data: 'prodi.nama_program_studi'
                },
                {
                    data: 'jenis_kelamin'
                },
                {
                    data: 'tempat_lahir'
                },
                {
                    data: 'tanggal_lahir'
                },
                {
                    data: 'id_mahasiswa'
                },
                {
                    data: 'nama_agama'
                },
                {
                    data: 'nik'
                },
                {
                    data: 'nisn'
                },
                {
                    data: 'npwp'
                },
                {
                    data: 'kewarganegaraan'
                },
                {
                    data: 'jalan'
                },
                {
                    data: 'dusun'
                },
                {
                    data: 'rt'
                },
                {
                    data: 'rw'
                },
                {
                    data: 'kelurahan'
                },
                {
                    data: 'kode_pos'
                },
                {
                    data: 'nama_wilayah'
                },
                {
                    data: 'nama_jenis_tinggal'
                },
                {
                    data: 'nama_alat_transportasi'
                },
                {
                    data: 'telepon'
                },
                {
                    data: 'handphone'
                },
                {
                    data: 'email'
                },
                {
                    data: 'penerima_kps'
                },
                {
                    data: 'nomor_kps'
                },
                {
                    data: 'nik_ayah'
                },
                {
                    data: 'nama_ayah'
                },
                {
                    data: 'tanggal_lahir_ayah'
                },
                {
                    data: 'nama_pendidikan_ayah'
                },
                {
                    data: 'nama_pekerjaan_ayah'
                },
                {
                    data: 'nama_penghasilan_ayah'
                },
                {
                    data: 'nama_ibu_kandung'
                },
                {
                    data: 'tanggal_lahir_ibu'
                },
                {
                    data: 'nama_pendidikan_ibu'
                },
                {
                    data: 'nama_pekerjaan_ibu'
                },
                {
                    data: 'nama_penghasilan_ibu'
                },
                {
                    data: 'nama_wali'
                },
                {
                    data: 'tanggal_lahir_wali'
                },
                {
                    data: 'nama_pendidikan_wali'
                },
                {
                    data: 'nama_pekerjaan_wali'
                },
                {
                    data: 'nama_penghasilan_wali'
                },
                {
                    data: 'nama_kebutuhan_khusus_mahasiswa'
                },
                {
                    data: 'nama_kebutuhan_khusus_ayah'
                },
                {
                    data: 'nama_kebutuhan_khusus_ibu'
                },
                {
                    data: 'ipk'
                },
                {
                    data: 'total_sks'
                },
                {
                    data: 'nim'
                }
            ],
            responsive: true,
            autoWidth: false,
            dom: "lBfrtip", // urutan: length menu → buttons → filter → ...
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"],
            ],
        });

        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print").addClass("btn btn-primary me-1 mt-2 mb-2");

    });
</script>
@endpush



@endsection