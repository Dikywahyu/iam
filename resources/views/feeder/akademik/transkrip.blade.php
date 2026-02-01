<!-- View: feeder.akademik.transkrip -->
<!-- View: feeder.dosen -->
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
                            <option value="1">Aktif</option>
                            <option value="25">TUGAS DI INSTANSI LAIN</option>
                            <option value="20">Cuti</option>
                            <option value="27">TUGAS BELAJAR</option>
                            <option value="24">IJIN BELAJAR </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Prodi</label>
                        <select id="filterProdi" class="form-select mt-1">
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
                                <th>Nama</th>
                                <th>NIDN</th>
                                <th>NUPTK</th>
                                <th>NIP</th>
                                <th>Kelamin</th>
                                <th>Agama</th>
                                <th>Tempat Lahir</th>
                                <th>Tanggal Lahir</th>
                                <th>Status Aktif</th>
                                <th>Ibu Kandung</th>
                                <th>NIK</th>
                                <th>NPWP</th>
                                <th>Jenis SDM</th>
                                <th>no_sk_cpns</th>
                                <th>tanggal_sk_cpns</th>
                                <th>no_sk_pengangkatan</th>
                                <th>mulai_sk_pengangkatan</th>
                                <th>nama_lembaga_pengangkatan</th>
                                <th>nama_pangkat_golongan</th>
                                <th>nama_sumber_gaji</th>
                                <th>jalan</th>
                                <th>dusun</th>
                                <th>rt</th>
                                <th>rw</th>
                                <th>ds_kel</th>
                                <th>kode_pos</th>
                                <th>nama_wilayah</th>
                                <th>telepon</th>
                                <th>handphone</th>
                                <th>email</th>
                                <th>status_pernikahan</th>
                                <th>nama_suami_istri</th>
                                <th>nip_suami_istri</th>
                                <th>tanggal_mulai_pns</th>
                                <th>nama_pekerjaan_suami_istri</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDosen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Atur Program Studi Dosen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formUpdateDosen">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Cari Nama Dosen</label>
                        <select name="id_dosen" id="selectDosen" class="form-control" style="width: 100%">
                            <option value="">-- Cari Nama Dosen --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Program Studi</label>
                        <input type="text" id="nama_prodi_display" class="form-control" readonly>
                        <input type="hidden" name="id_prodi" id="id_prodi_hidden">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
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


        $('#filterStatus, #filterProdi  ').on('change', function() {
            table.ajax.reload();
            console.log($('#filterStatus').val());
            console.log($('#filterProdi').val());
        });

        $('#resetFilter').on('click', function() {
            $('#filterStatus, #filterProdi ').val('');
            table.ajax.reload();
        });

        var table = $('#dataPermission').DataTable({
            responsive: true,
            ajax: {
                url: '{{ route("dosenpt.index") }}',
                dataSrc: 'data',
                data: function(d) {
                    d.id_status_aktif = $('#filterStatus').val();
                    d.id_prodi = $('#filterProdi').val();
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
                    $.get(`/campus/getdosen`, function(res) {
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
                            <div class="btn-group btn-group-sm" role="group">
                                <button id="btnGroupDrop1" type="button" class="btn bg-primary-subtle text-primary  dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Aksi
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                    <a class="dropdown-item" target="_blank" href="dataaktivitasmengajardosen/${row.id_dosen}">Aktivitas Mengajar Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="datadosenpembimbing/${row.id_dosen}">Dosen Pembimbing</a>
                                    <a class="dropdown-item" target="_blank" href="datadosenpengajarkelaskuliah/${row.id_dosen}">Dosen Pengajar Kelas Kuliah</a>
                                    <a class="dropdown-item" target="_blank" href="datamahasiswabimbingandosen/${row.id_dosen}">Mahasiswa Bimbingan Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="datadetailpenugasandosen/${row.id_dosen}">Detail Penugasan Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="datariwayatfungsionaldosen/${row.id_dosen}">Riwayat Fungsional Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="datariwayatpangkatdosen/${row.id_dosen}">Riwayat Pangkat Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="datariwayatpendidikandosen/${row.id_dosen}">Riwayat Pendidikan Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="datariwayatsertifikasidosen/${row.id_dosen}">Riwayat Sertifikasi Dosen</a>
                                    <a class="dropdown-item" target="_blank" href="datariwayatpenelitiandosen/${row.id_dosen}">Riwayat Penelitian Dosen</a>
                                </div>
                            </div> 
                        `;
                    },
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'nama_dosen'
                },
                {
                    data: 'nidn'
                },
                {
                    data: 'nuptk'
                },
                {
                    data: 'nip'
                },
                {
                    data: 'jenis_kelamin'
                },
                {
                    data: 'nama_agama'
                },
                {
                    data: 'tempat_lahir'
                },
                {
                    data: 'tanggal_lahir'
                },
                {
                    data: 'nama_status_aktif'
                },
                {
                    data: 'nama_ibu_kandung'
                },
                {
                    data: 'nik'
                },
                {
                    data: 'npwp'
                },
                {
                    data: 'nama_jenis_sdm'
                },
                {
                    data: 'no_sk_cpns'
                },
                {
                    data: 'tanggal_sk_cpns'
                },
                {
                    data: 'no_sk_pengangkatan'
                },
                {
                    data: 'mulai_sk_pengangkatan'
                },
                {
                    data: 'nama_lembaga_pengangkatan'
                },
                {
                    data: 'nama_pangkat_golongan'
                },
                {
                    data: 'nama_sumber_gaji'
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
                    data: 'ds_kel'
                },
                {
                    data: 'kode_pos'
                },
                {
                    data: 'nama_wilayah'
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
                    data: 'status_pernikahan'
                },
                {
                    data: 'nama_suami_istri'
                },
                {
                    data: 'nip_suami_istri'
                },
                {
                    data: 'tanggal_mulai_pns'
                },
                {
                    data: 'nama_pekerjaan_suami_istri'
                },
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