@extends('layouts.app')

@section('title', 'Portal Gaji Mandiri')

@section('content')
<div class="container-fluid">
    <!-- Header sambutan -->
    <div class="card bg-primary-subtle text-primary shadow-none position-relative overflow-hidden mb-4 border-0">
        <div class="card-body px-4 py-4">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="fw-bold mb-2">Selamat Datang, {{ $karyawan->first_name }} {{ $karyawan->last_name }}!</h3>
                    <p class="mb-0 text-dark-emphasis">NIPY: <strong>{{ $karyawan->user_id ?? $karyawan->id_user }}</strong> | Jabatan: <strong>{{ $karyawan->jabatan ?? '-' }}</strong></p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <a href="{{ route('portal.slip.profil.edit') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                        <i class="ti ti-user-edit fs-4"></i> <span>Edit Data Diri & Keluarga</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Widget Jam Kerja Minggu Ini & Rinciannya (Circular Progress) -->
    @php
        // Pastikan persentase berada di antara 0 - 100 untuk visual lingkaran
        $persen = min(max($persentaseCapaian ?? 0, 0), 100);
        $radius = 34;
        $keliling = 2 * pi() * $radius;
        $offset = $keliling - ($persen / 100) * $keliling;
    @endphp

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-white overflow-hidden">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-lg-7 d-flex align-items-center">
                            <!-- Circular Progress Lingkaran -->
                            <div class="position-relative d-inline-flex align-items-center justify-content-center me-4 flex-shrink-0" style="width: 84px; height: 84px;">
                                <svg width="84" height="84" viewBox="0 0 84 84" style="transform: rotate(-90deg);">
                                    <!-- Lingkaran Background (Track) -->
                                    <circle cx="42" cy="42" r="{{ $radius }}" fill="transparent" stroke="var(--bs-primary-bg-subtle, #eef2ff)" stroke-width="7"></circle>
                                    <!-- Lingkaran Progress -->
                                    <circle cx="42" cy="42" r="{{ $radius }}" fill="transparent" stroke="var(--bs-primary, #5d87ff)" stroke-width="7" stroke-linecap="round"
                                        stroke-dasharray="{{ round($keliling, 2) }}"
                                        stroke-dashoffset="{{ round($offset, 2) }}"
                                        style="transition: stroke-dashoffset 0.6s ease;">
                                    </circle>
                                </svg>
                                <!-- Teks Persentase di Tengah Lingkaran -->
                                <div class="position-absolute text-center">
                                    <span class="fw-bold text-primary fs-3">{{ $persentaseCapaian ?? 0 }}%</span>
                                </div>
                            </div>

                            <div class="w-100">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h6 class="text-muted fw-semibold mb-0 text-uppercase fs-2 tracking-wider">Total Jam Kerja Minggu Ini</h6>
                                    <span class="badge bg-primary-subtle text-primary fw-semibold fs-2 px-2 py-1">Target {{ $targetJam ?? 40 }} Jam</span>
                                </div>
                                <h2 class="fw-bold text-dark mb-1">{{ $formatJamKerja ?? '0 Jam 0 Menit' }}</h2>
                                <p class="text-muted fs-2 mb-0">
                                    Capaian saat ini <strong class="text-primary">{{ $persentaseCapaian ?? 0 }}%</strong> dari target mingguan
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                            <!-- Tombol Toggle Detail Rincian -->
                            <button class="btn btn-light-primary text-primary fw-semibold d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="collapse" data-bs-target="#rincianCollapse" aria-expanded="false" aria-controls="rincianCollapse">
                                <i class="ti ti-list-details fs-4"></i> <span>Lihat Rincian Harian</span>
                            </button>
                        </div>
                    </div>

                    <!-- Bagian Detail Rincian (Hidden by Default) -->
                    <div class="collapse mt-4" id="rincianCollapse">
                        <div class="card card-body bg-light-subtle border border-light-subtle rounded-3 p-3">
                            <h6 class="fw-semibold mb-3 text-dark">Rincian Pasangan Tap Absen Minggu Ini</h6>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered align-middle fs-2 mb-0 bg-white rounded-2 overflow-hidden">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="py-2">Tanggal</th>
                                            <th class="py-2">Tap Masuk</th>
                                            <th class="py-2">Tap Keluar</th>
                                            <th class="py-2">Durasi Bersih</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($rincianHarian ?? [] as $detail)
                                            <tr>
                                                <td class="py-2 fw-semibold text-dark">{{ $detail['tanggal'] }}</td>
                                                <td class="py-2"><span class="badge bg-success-subtle text-success px-2 py-1">{{ $detail['masuk'] }}</span></td>
                                                <td class="py-2"><span class="badge bg-warning-subtle text-warning px-2 py-1">{{ $detail['keluar'] }}</span></td>
                                                <td class="py-2"><strong class="text-primary">{{ $detail['durasi'] }}</strong></td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-3 text-muted fst-italic">Belum ada pasangan tap Masuk & Keluar yang valid minggu ini.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Slip Gaji Milik Sendiri -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h4 class="card-title fw-semibold mb-3">Daftar Slip Gaji Saya</h4>
            
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Periode Gaji</th>
                            <th>Total Tunjangan</th>
                            <th>Total Potongan</th>
                            <th>Gaji Bersih (THP)</th>
                            <th>Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($listSlip as $index => $slip)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td><span class="fw-semibold">{{ $slip->periodeGaji->nama ?? '-' }}</span></td>
                                <td>Rp {{ number_format($slip->total_tunjangan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($slip->total_potongan, 0, ',', '.') }}</td>
                                <td><strong class="text-primary">Rp {{ number_format($slip->gaji_bersih, 0, ',', '.') }}</strong></td>
                                <td>
                                    @if($slip->status_pembayaran === 'paid')
                                        <span class="badge bg-success-subtle text-success">Paid</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning">Pending</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php 
                                        $hashId = rtrim(strtr(base64_encode($slip->id . '|' . config('app.key')), '+/', '-_'), '=');
                                    @endphp
                                    <a href="{{ url('/kepegawaian/rekap-gaji/' . $hashId . '/slip') }}" target="_blank" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1">
                                        <i class="ti ti-file-text fs-4"></i> Cetak Slip
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted fst-italic">Belum ada riwayat slip gaji yang diterbitkan untuk Anda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection 