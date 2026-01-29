@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8 d-flex align-items-stretch">
            <div
                class="card w-100 bg-primary-subtle overflow-hidden shadow-none">
                <div class="card-body position-relative">
                    <div class="row">
                        <div class="col-sm-7">
                            <div
                                class="d-flex align-items-center mb-7">
                                <div class="rounded-circle overflow-hidden me-6">
                                    <img
                                        src="{{ asset(auth()->user()->profile_photo ?? 'adm/assets/images/profile/user-1.jpg') }}"
                                        alt="modernize-img"
                                        width="40"
                                        height="40" />
                                </div>
                                <h5 class="fw-semibold mb-0 fs-5">
                                    Welcome back {{ auth()->user()->name  }}!<br>
                                    <small class="fw-lighter mb-1 d-block">{{ auth()->user()->getRoleNames()->first() }}</small>
                                </h5>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="border-end pe-4 border-muted border-opacity-10">
                                    <h3 class="mb-1 fw-semibold fs-8 d-flex align-content-center">{{ \Carbon\Carbon::now()->translatedFormat('d F') }}
                                    </h3>
                                    <p class="mb-0 text-dark">Today’s </p>
                                </div>
                                <div class="ps-4">
                                    <h3 class="mb-1 fw-semibold fs-8 d-flex align-content-center" id="clock">
                                    </h3>
                                    <p class="mb-0 text-dark">Clock</p>
                                </div>
                                @push('scripts')
                                <script>
                                    $(document).ready(function() {
                                        function updateClock() {
                                            const now = new Date();
                                            const hours = String(now.getHours()).padStart(2, '0');
                                            const minutes = String(now.getMinutes()).padStart(2, '0');
                                            const seconds = String(now.getSeconds()).padStart(2, '0');

                                            const time = `${hours}:${minutes}:${seconds}`;
                                            $('#clock').text(time);
                                        }

                                        // Perbarui jam setiap detik
                                        setInterval(updateClock, 1000);

                                        // Jalankan langsung saat halaman dimuat
                                        updateClock();
                                    });
                                </script>
                                @endpush
                            </div>
                        </div>
                        <div class="col-sm-5">
                            <div
                                class="welcome-bg-img mb-n7 text-end">
                                <img
                                    src="{{ asset('adm/assets/images/backgrounds/welcome-bg.svg') }}"
                                    alt="modernize-img"
                                    class="img-fluid" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4 d-flex align-items-stretch">

        </div>
        <div class="col-lg-12 col-xl-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">

                    <div class="row justify-content-center">


                        @role('Super Admin') {{-- Asumsi menu System hanya untuk Super Admin --}}

                        {{-- Header Menu System --}}
                        <div class="row pt-4">
                            <div class="col-12">
                                <h4 class="mb-4">
                                    <span class="rounded-3 me-2">
                                        <i class="ti ti-app-window"></i>
                                    </span>
                                    MENU SYSTEM
                                </h4>
                            </div>
                        </div>

                        {{-- Sub-Menu System (Grid Tombol) --}}
                        <div class="row justify-content-start">
                            @can('Manage User')
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('system.user') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-user-circle" style="font-size: 80px;"></i><br>
                                    User
                                </a>
                            </div>
                            @endcan

                            @can('Manage Role')
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('system.role') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-users" style="font-size: 80px;"></i><br>
                                    Role
                                </a>
                            </div>
                            @endcan

                            @can('Manage Permission')
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('system.permission') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-lock-access" style="font-size: 80px;"></i><br>
                                    Permissions
                                </a>
                            </div>
                            @endcan

                            @can('Manage Feeder')
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('feeder.manages.view') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-database-import" style="font-size: 80px;"></i><br>
                                    Feeder
                                </a>
                            </div>
                            @endcan
                        </div>

                        <div class="row pt-4">
                            <div class="col-12">
                                <h4 class="mb-4">
                                    <span class="rounded-3 me-2">
                                        <i class="ti ti-home"></i> {{-- Menggunakan ikon induk: ti-home --}}
                                    </span>
                                    MENU CAMPUS
                                </h4>
                            </div>
                        </div>

                        <div class="row justify-content-start">

                            {{-- Universitas --}}
                            @can('Universitas')
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('feeder.universitas') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-building-community" style="font-size: 80px;"></i><br>
                                    Universitas
                                </a>
                            </div>
                            @endcan

                            {{-- Fakultas --}}
                            @can('Fakultas')
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('campus.fakultas') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-school" style="font-size: 80px;"></i><br>
                                    Fakultas
                                </a>
                            </div>
                            @endcan

                            {{-- Prodi --}}
                            @can('Prodi')
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('campus.prodi') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-notebook" style="font-size: 80px;"></i><br>
                                    Prodi
                                </a>
                            </div>
                            @endcan

                            {{-- Mahasiswa --}}
                            @can('Mahasiswa')
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('campus.mahasiswa') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-users" style="font-size: 80px;"></i><br>
                                    Mahasiswa
                                </a>
                            </div>
                            @endcan

                            {{-- Dosen --}}
                            @can('Dosen')
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('campus.dosen') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-tie" style="font-size: 80px;"></i><br>
                                    Dosen
                                </a>
                            </div>
                            @endcan

                            {{-- Referensi --}}
                            @can('Referensi')
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('campus.referensi') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-list-details" style="font-size: 80px;"></i><br>
                                    Referensi
                                </a>
                            </div>
                            @endcan


                        </div>
                        @endrole



                        @role('Super Admin|Payroll Manager|HR Staff')
                        <div class="row pt-4">
                            <div class="col-12">
                                <h4 class="mb-4">
                                    <span class="rounded-3 me-2">
                                        <i class="ti ti-cash"></i>
                                    </span>
                                    MENU PENGGAJIAN (PAYROLL)
                                </h4>
                            </div>
                        </div>

                        <div class="row justify-content-start">

                            @can('Department')
                            {{-- Data Departemen --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('gaji.department') }}" class="btn waves-effect waves-light btn-outline-primary m-2 text-center">
                                    <i class="ti ti-layout-grid" style="font-size: 80px;"></i><br>
                                    Departemen
                                </a>
                            </div>
                            @endcan

                            @can('Jabatan')
                            {{-- Data Jabatan --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('gaji.jabatan') }}" class="btn waves-effect waves-light btn-outline-primary m-2 text-center">
                                    <i class="ti ti-briefcase" style="font-size: 80px;"></i><br>
                                    Jabatan (Position)
                                </a>
                            </div>
                            @endcan
                            @can('Employee')
                            {{-- Data Karyawan --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('gaji.employee') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-user-check" style="font-size: 80px;"></i><br>
                                    Data Karyawan
                                </a>
                            </div>
                            @endcan

                            @can('PayrollPeriod')
                            {{-- Periode Gaji --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('gaji.payrollperiod') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-calendar" style="font-size: 80px;"></i><br>
                                    Periode Gaji
                                </a>
                            </div>
                            @endcan

                            @can('Komponen Gaji')
                            {{-- Komponen Gaji --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('gaji.salarycomponent') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-receipt-2" style="font-size: 80px;"></i><br>
                                    Komponen Gaji
                                </a>
                            </div>
                            @endcan

                            @can('EmployeeSalaryDetail')
                            {{-- Detail Gaji Individu --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('gaji.detalgajiindividu') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-id" style="font-size: 80px;"></i><br>
                                    Detail Gaji Individu
                                </a>
                            </div>
                            @endcan

                            {{-- Tambahkan menu lain jika ada --}}

                        </div>
                        @endrole
                        {{-- Menggunakan @endrole untuk menutup @role('...') --}}

                        @role('Super Admin|Sarpras')
                        <div class="row pt-4">
                            <div class="col-12">
                                <h4 class="mb-4">
                                    <span class="rounded-3 me-2">
                                        <i class="ti ti-building-warehouse"></i>
                                    </span>
                                    MENU SARPRAS
                                </h4>
                            </div>
                        </div>

                        <div class="row justify-content-start">

                            {{-- KELOMPOK MASTER --}}

                            {{-- Jenis Barang --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('sarpras.jenis-barang') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-asset" style="font-size: 80px;"></i><br>
                                    Jenis Barang
                                </a>
                            </div>

                            {{-- Master Ruangan --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('sarpras.ruangan') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-layout" style="font-size: 80px;"></i><br>
                                    Master Ruangan
                                </a>
                            </div>

                            {{-- Aset Individual --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('sarpras.aset-individual') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-tags" style="font-size: 80px;"></i><br>
                                    Aset Individual
                                </a>
                            </div>

                            {{-- Stok Habis Pakai --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('sarpras.stok-habis-pakai') }}" class="btn waves-effect waves-light btn-outline-primary m-2">
                                    <i class="ti ti-box-seam" style="font-size: 80px;"></i><br>
                                    Stok Habis Pakai
                                </a>
                            </div>

                        </div>

                        <div class="row pt-4">
                            <div class="col-12">
                                <h4 class="mb-4">
                                    <span class="rounded-3 me-2">
                                        <i class="ti ti-receipt-2"></i>
                                    </span>
                                    TRANSAKSI SARPRAS
                                </h4>
                            </div>
                        </div>

                        <div class="row justify-content-start">

                            {{-- KELOMPOK TRANSAKSI --}}

                            {{-- Pengadaan Barang --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('sarpras.pengadaan') }}" class="btn waves-effect waves-light btn-outline-success m-2">
                                    <i class="ti ti-shopping-cart" style="font-size: 80px;"></i><br>
                                    Pengadaan Barang
                                </a>
                            </div>

                            {{-- Peminjaman Aset --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('sarpras.peminjaman') }}" class="btn waves-effect waves-light btn-outline-info m-2">
                                    <i class="ti ti-truck-delivery" style="font-size: 80px;"></i><br>
                                    Peminjaman Aset
                                </a>
                            </div>

                            {{-- Peminjaman Ruangan --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('sarpras.peminjaman-ruangan') }}" class="btn waves-effect waves-light btn-outline-info m-2">
                                    <i class="ti ti-calendar-event" style="font-size: 80px;"></i><br>
                                    Peminjaman Ruangan
                                </a>
                            </div>

                            {{-- Permintaan Perbaikan --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('sarpras.perbaikan') }}" class="btn waves-effect waves-light btn-outline-warning m-2">
                                    <i class="ti ti-tools" style="font-size: 80px;"></i><br>
                                    Permintaan Perbaikan
                                </a>
                            </div>

                            {{-- Pemusnahan Barang --}}
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('sarpras.pemusnahan') }}" class="btn waves-effect waves-light btn-outline-danger m-2">
                                    <i class="ti ti-trash" style="font-size: 80px;"></i><br>
                                    Pemusnahan Barang
                                </a>
                            </div>

                        </div>
                        @endrole
                        <div class="row justify-content-start">
                            <div class="col-md-2 col-6 d-grid gap-2">
                                <a href="{{ route('liputan.berita') }}" class="btn waves-effect waves-light btn-outline-primary  m-2">
                                    <i class="ti ti-camera" style="font-size: 80px;"></i><br>
                                    Liputan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



</div>
@endsection