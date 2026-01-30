<!-- View: layouts.menus -->

@role('Super Admin')
<li class="sidebar-item">
    <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
        <span class="rounded-3">
            <i class="ti ti-app-window"></i>
        </span>
        <span class="hide-menu">System</span>
    </a>
    <ul
        aria-expanded="false"
        class="collapse first-level">
        @can('Manage User')
        <li class="sidebar-item">
            <a href="{{ route('system.user') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">User</span>
            </a>
        </li>
        @endcan
        @can('Manage Role')
        <li class="sidebar-item">
            <a href="{{ route('system.role') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Role</span>
            </a>
        </li>
        @endcan
        @can('Manage Permission')
        <li class="sidebar-item">
            <a href="{{ route('system.permission') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Permissions</span>
            </a>
        </li>
        @endcan
        @can('Manage Feeder')
        <li class="sidebar-item">
            <a href="{{ route('feeder.manages.view') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Feeder</span>
            </a>
        </li>
        @endcan
    </ul>
</li>

<li class="sidebar-item mega-dropdown">
    <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
        <span class="rounded-3">
            <i class="ti ti-home"></i>
        </span>
        <span class="hide-menu">Campus</span>
    </a>
    <ul aria-expanded="false" class="collapse first-level">
        <div class="row">
            {{-- KOLOM 1: DATA MASTER AKADEMIK --}}
            <div class="col-md-4">
                <li class="nav-small-cap">
                    <span class="hide-menu text-primary fw-bold">MASTER DATA</span>
                </li>
                @can('Universitas')
                <li class="sidebar-item">
                    <a href="{{ route('feeder.universitas') }}" class="sidebar-link">
                        <i class="ti ti-circle"></i>
                        <span class="hide-menu">Universitas</span>
                    </a>
                </li>
                @endcan
                @can('Fakultas')
                <li class="sidebar-item">
                    <a href="{{ route('campus.fakultas') }}" class="sidebar-link">
                        <i class="ti ti-circle"></i>
                        <span class="hide-menu">Fakultas</span>
                    </a>
                </li>
                @endcan
                @can('Prodi')
                <li class="sidebar-item">
                    <a href="{{ route('campus.prodi') }}" class="sidebar-link">
                        <i class="ti ti-circle"></i>
                        <span class="hide-menu">Prodi</span>
                    </a>
                </li>
                @endcan
            </div>

            {{-- KOLOM 2: SUMBER DAYA --}}
            <div class="col-md-4">
                <li class="nav-small-cap">
                    <span class="hide-menu text-primary fw-bold">CIVITAS</span>
                </li>
                @can('Dosen')
                <li class="sidebar-item">
                    <a href="{{ route('campus.dosen') }}" class="sidebar-link">
                        <i class="ti ti-circle"></i>
                        <span class="hide-menu">Dosen</span>
                    </a>
                </li>
                @endcan
                @can('Mahasiswa')
                <li class="sidebar-item">
                    <a href="{{ route('campus.mahasiswa') }}" class="sidebar-link">
                        <i class="ti ti-circle"></i>
                        <span class="hide-menu">Mahasiswa</span>
                    </a>
                </li>
                @endcan
                @can('Referensi')
                <li class="sidebar-item">
                    <a href="{{ route('campus.referensi') }}" class="sidebar-link">
                        <i class="ti ti-circle"></i>
                        <span class="hide-menu">Referensi</span>
                    </a>
                </li>
                @endcan
            </div>

            {{-- KOLOM 3: LAYANAN ADMINISTRASI (SURAT) --}}
            <div class="col-md-4">
                <li class="nav-small-cap">
                    <span class="hide-menu text-primary fw-bold">LAYANAN SURAT</span>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('surat.pengajuan.view') }}" class="sidebar-link">
                        <i class="ti ti-circle"></i>
                        <span class="hide-menu">Pengajuan Surat</span>
                    </a>
                </li>
                @can('surat.manage-jenis')
                <li class="sidebar-item">
                    <a href="{{ route('surat.jenis.view') }}" class="sidebar-link">
                        <i class="ti ti-circle"></i>
                        <span class="hide-menu">Jenis Surat</span>
                    </a>
                </li>
                @endcan
            </div>
        </div>
    </ul>
</li>

<li class="sidebar-item">
    <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
        <span class="rounded-3">
            <i class="ti ti-book"></i>
        </span>
        <span class="hide-menu">Perkuliahan</span>
    </a>
    <ul
        aria-expanded="false"
        class="collapse first-level">
        @can('Kurikulum')
        <li class="sidebar-item">
            <a href="{{ route('campus.kurikulum') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Kurikulum</span>
            </a>
        </li>
        @endcan
        @can('Mata Kuliah')
        <li class="sidebar-item">
            <a href="{{ route('campus.matakuliah') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Mata Kuliah</span>
            </a>
        </li>
        @endcan
        @can('Kelas Perkuliahan')
        <li class="sidebar-item">
            <a href="{{ route('campus.kelasperkuliahan') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Kelas Perkuliahan</span>
            </a>
        </li>
        @endcan
        @can('Aktivitas Kuliah')
        <li class="sidebar-item">
            <a href="{{ route('campus.aktivitaskuliah') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Aktivitas Kuliah</span>
            </a>
        </li>
        @endcan
        @can('Aktivitas Mahasiswa')
        <li class="sidebar-item">
            <a href="{{ route('campus.aktivitasmahasiswa') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Aktivitas Mahasiswa</span>
            </a>
        </li>
        @endcan
    </ul>
</li>

<li class="sidebar-item  mega-dropdown">
    <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
        <span class="rounded-3">
            <i class="ti ti-settings"></i>
        </span>
        <span class="hide-menu">Referensi</span>
    </a>
    <ul aria-expanded="false" class="collapse first-level">

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.agama') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Agama</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.bentukpendidikan') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Bentuk Pendidikan</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.ikatankerjasdm') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Ikatan Kerja</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.jabfung') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Jabfung</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.jalurmasuk') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Jalur Masuk</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.jenisevaluasi') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Jenis Evaluasi</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.jeniskeluar') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Jenis Keluar</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.jenissertifikasi') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Jenis Sertifikasi</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.jenissms') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Jenis SMS</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.jenispendaftaran') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Jenis Pendaftaran</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.jenistinggal') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Jenis Tinggal</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.jenjangpendidikan') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Jenjang Pendidikan</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.lembagapangkat') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Lembaga Pengangkat</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.negara') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Negara</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.levelwilayah') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Level Wilayah</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.tahunajar') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Tahun Ajaran</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.statusmahasiswa') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Status Mahasiswa</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.statuskepegawaian') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Status Kepegawaian</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.statuskeaktifanpegawai') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Status Keaktifan Pegawai</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.semester') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Semester</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.penghasilan') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Penghasilan</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.pangkatgolongan') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Pangkat Golongan</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.periode') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Periode</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.alattransportasi') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Alat Transportasi</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.pembiayaan') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Pembiayaan</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.jenisprestasi') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Jenis Prestasi</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.tingkatprestasi') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Tingkat Prestasi</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.allprodi') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Seluruh Prodi</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.allpt') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Seluruh Perguruan Tinggi</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.kategorikegiatan') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Kategori Kegiatan</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.jenissubstansi') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Jenis Substansi</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.pekerjaan') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Pekerjaan</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('feeder.referensi.wilayah') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Wilayah</span>
            </a>
        </li>

    </ul>
</li>
@endrole

@role('Super Admin|Sarpras')
<li class="sidebar-item">
    <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
        <span class="rounded-3">
            <i class="ti ti-building-warehouse"></i>
        </span>
        <span class="hide-menu">SARPRAS</span>
    </a>
    <ul aria-expanded="false" class="collapse first-level">


        <li class="sidebar-item">
            <a href="{{ route('sarpras.jenis-barang') }}" class="sidebar-link">
                <i class="ti ti-asset"></i>
                <span class="hide-menu">Jenis Barang</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('sarpras.ruangan') }}" class="sidebar-link">
                <i class="ti ti-layout"></i>
                <span class="hide-menu">Master Ruangan</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('sarpras.pengadaan') }}" class="sidebar-link">
                <i class="ti ti-shopping-cart"></i>
                <span class="hide-menu">Pengadaan Barang</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('sarpras.aset-individual') }}" class="sidebar-link">
                <i class="ti ti-tags"></i>
                <span class="hide-menu">Aset Individual</span>
            </a>
        </li>


        <li class="sidebar-item">
            <a href="{{ route('sarpras.stok-habis-pakai') }}" class="sidebar-link">
                <i class="ti ti-box-seam"></i>
                <span class="hide-menu">Stok Habis Pakai</span>
            </a>
        </li>


        <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">TRANSAKSI</span>
        </li>


        <li class="sidebar-item">
            <a href="{{ route('sarpras.pemusnahan') }}" class="sidebar-link">
                <i class="ti ti-trash"></i>
                <span class="hide-menu">Pemusnahan Barang</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('sarpras.perbaikan') }}" class="sidebar-link">
                <i class="ti ti-tools"></i>
                <span class="hide-menu">Permintaan Perbaikan</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('sarpras.peminjaman') }}" class="sidebar-link">
                <i class="ti ti-truck-delivery"></i>
                <span class="hide-menu">Peminjaman Aset</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('sarpras.peminjaman-ruangan') }}" class="sidebar-link">
                <i class="ti ti-calendar-event"></i>
                <span class="hide-menu">Peminjaman Ruangan</span>
            </a>
        </li>

    </ul>
</li>
@endrole


@role('Super Admin|PSIK')
<li class="sidebar-item">
    <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
        <span class="rounded-3">
            <i class="ti ti-camera"></i>
        </span>
        <span class="hide-menu">Liputan</span>
    </a>
    <ul
        aria-expanded="false"
        class="collapse first-level">
        @can('Liputan')
        <li class="sidebar-item">
            <a href="{{ route('liputan.berita') }}" class="sidebar-link">
                <i class="ti ti-circle"></i>
                <span class="hide-menu">Berita</span>
            </a>
        </li>
        @endcan

    </ul>
</li>
@endrole


@role('Super Admin|Payroll Manager|HR Staff|Finance Staff|Employee')
<li class="sidebar-item">
    <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
        <span class="rounded-3">
            <i class="ti ti-cash"></i> {{-- Menggunakan ikon yang lebih relevan untuk Gaji --}}
        </span>
        <span class="hide-menu">Penggajian </span>
    </a>
    <ul aria-expanded="false" class="collapse first-level">

        {{-- =============================================== --}}
        {{-- I. DATA MASTER & STRUKTURAL (HR/PM/SA) --}}
        {{-- Menggunakan permission 'view-master-data' atau 'view-position'/'view-department' --}}
        {{-- =============================================== --}}

        @can('Department')
        <li class="sidebar-item">
            <a href="{{ route('gaji.department') }}" class="sidebar-link">
                <i class="ti ti-circle-dotted"></i>
                <span class="hide-menu">Departemen</span>
            </a>
        </li>
        @endcan
        @can('Jabatan')
        <li class="sidebar-item">
            <a href="{{ route('gaji.jabatan') }}" class="sidebar-link">
                <i class="ti ti-circle-dotted"></i>
                <span class="hide-menu">Jabatan (Position)</span>
            </a>
        </li>
        @endcan
        @can('Komponen Gaji')
        <li class="sidebar-item">
            <a href="{{ route('gaji.salarycomponent') }}" class="sidebar-link">
                <i class="ti ti-receipt-2"></i>
                <span class="hide-menu">Komponen Gaji</span>
            </a>
        </li>
        @endcan

        @can('PayrollPeriod')
        <li class="sidebar-item">
            <a href="{{ route('gaji.payrollperiod') }}" class="sidebar-link">
                <i class="ti ti-calendar"></i>
                <span class="hide-menu">Periode Gaji</span>
            </a>
        </li>
        @endcan

        {{-- =============================================== --}}
        {{-- II. DATA KARYAWAN & DETAIL (HR/PM/SA) --}}
        {{-- =============================================== --}}
        @can('Employee')
        <li class="sidebar-item">
            <a href="{{ route('gaji.employee') }}" class="sidebar-link">
                <i class="ti ti-user-check"></i>
                <span class="hide-menu">Data Karyawan</span>
            </a>
        </li>
        @endcan

        @can('EmployeeSalaryDetail')
        <li class="sidebar-item">
            <a href="{{ route('gaji.detalgajiindividu') }}" class="sidebar-link">
                <i class="ti ti-id"></i>
                <span class="hide-menu">Detail Gaji Individu</span>
            </a>
        </li>
        @endcan

        {{-- =============================================== --}}
        {{-- III. PROSES GAJI & RIWAYAT (PM/SA/Finance) --}}
        {{-- =============================================== --}}


        @can('PayrollComponentHistory')
        <!-- <li class="sidebar-item">
            <a href="{{ route('system.user') }}" class="sidebar-link">
                <i class="ti ti-receipt-2"></i>
                <span class="hide-menu">Riwayat Gaji (Slip)</span>
            </a>
        </li> -->
        @endcan




    </ul>
</li>
@endrole