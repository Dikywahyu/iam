@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
@php
	$dn = $dashboardNotice ?? [];
	$pendingCutiTotal = $dn['pending_cuti_count'] ?? 0;
	$pendingIzinTotal = $dn['pending_izin_count'] ?? 0;
	$ps = $dn['personal_summary'] ?? null;
@endphp

@if(!empty($dn['can_approve']) && ($pendingCutiTotal > 0 || $pendingIzinTotal > 0))
<div class="row mb-4">
	<div class="col-12">
		<div class="card border border-warning shadow-sm mb-0" style="background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%);">
			<div class="card-body p-4">
				<div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
					<div class="d-flex align-items-start gap-3">
						<div class="p-3 bg-warning-subtle text-warning rounded-circle flex-shrink-0">
							<i class="ti ti-bell-exclamation fs-6"></i>
						</div>
						<div>
							<div class="d-flex flex-wrap align-items-center gap-2 mb-1">
								<h5 class="fw-bold mb-0 text-dark">
									Perhatian Persetujuan:
									@if($pendingCutiTotal > 0) {{ $pendingCutiTotal }} Cuti @endif
									@if($pendingCutiTotal > 0 && $pendingIzinTotal > 0) &amp; @endif
									@if($pendingIzinTotal > 0) {{ $pendingIzinTotal }} Izin @endif
									Menunggu Konfirmasi
								</h5>
								<span class="badge bg-warning text-dark fw-semibold">
									{{ !empty($dn['is_kepegawaian']) ? 'Akses Kepegawaian (Semua Unit)' : 'Penanggung Jawab Unit Kerja' }}
								</span>
							</div>
							<p class="text-muted fs-2 mb-2">
								@if(!empty($dn['is_kepegawaian']))
									Terdapat pengajuan berstatus <strong>Pending</strong> yang membutuhkan tindak lanjut persetujuan dari Penanggung Jawab unit atau Kepegawaian.
								@else
									Terdapat pengajuan dari anggota unit kerja Anda. Apabila Anda berhalangan melakukan konfirmasi, silakan hubungi bagian <strong>Kepegawaian</strong> untuk proses ACC.
								@endif
							</p>
							<div class="d-flex flex-wrap gap-2">
								@foreach(($dn['pending_cuti_items'] ?? collect()) as $pendingCuti)
									@php
										$pKaryawan = $pendingCuti->karyawan;
										$pNama = $pKaryawan ? trim($pKaryawan->first_name . ' ' . ($pKaryawan->last_name ?? '')) : '-';
										$pUnit = $pKaryawan?->unitKerja?->nama_unit ?? ($pKaryawan?->unit_kerja ?? '-');
									@endphp
									<span class="badge bg-white text-dark border fw-normal px-2 py-1">
										<strong class="text-primary">[Cuti]</strong> <strong>{{ $pNama }}</strong> ({{ $pUnit }}) &bull; {{ $pendingCuti->jenis_cuti }} ({{ $pendingCuti->jumlah_hari }} hr)
									</span>
								@endforeach
								@foreach(($dn['pending_izin_items'] ?? collect()) as $pendingIzin)
									@php
										$iKaryawan = $pendingIzin->karyawan;
										$iNama = $iKaryawan ? trim($iKaryawan->first_name . ' ' . ($iKaryawan->last_name ?? '')) : '-';
										$iUnit = $iKaryawan?->unitKerja?->nama_unit ?? ($iKaryawan?->unit_kerja ?? '-');
									@endphp
									<span class="badge bg-white text-dark border fw-normal px-2 py-1">
										<strong class="text-info">[Izin]</strong> <strong>{{ $iNama }}</strong> ({{ $iUnit }}) &bull; {{ $pendingIzin->jenis_izin }}
									</span>
								@endforeach
							</div>
						</div>
					</div>
					<div class="d-flex flex-wrap gap-2 flex-shrink-0">
						@if($pendingCutiTotal > 0)
						<a href="{{ route('kepegawaian.cuti.index', ['tab' => 'approval']) }}" class="btn btn-warning text-dark fw-semibold d-flex align-items-center gap-2">
							<i class="ti ti-checks fs-4"></i>
							<span>ACC Cuti ({{ $pendingCutiTotal }})</span>
						</a>
						@endif
						@if($pendingIzinTotal > 0)
						<a href="{{ route('kepegawaian.perizinan.index', ['tab' => 'approval']) }}" class="btn btn-info text-white fw-semibold d-flex align-items-center gap-2">
							<i class="ti ti-checklist fs-4"></i>
							<span>ACC Izin ({{ $pendingIzinTotal }})</span>
						</a>
						@endif
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endif

@if($ps && (($ps['total_cuti_kali'] ?? 0) > 0 || ($ps['total_izin_kali'] ?? 0) > 0 || !empty($dn['can_request_cuti'])))
@php
	$kuotaPct = ($ps['kuota_tahunan'] ?? 12) > 0
		? min(100, round((($ps['sisa_kuota_cuti'] ?? 0) / $ps['kuota_tahunan']) * 100))
		: 0;
@endphp
<div class="row g-3 mb-4">
	<div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2">
		<div class="d-flex align-items-center gap-2">
			<span class="badge bg-primary rounded-circle p-2 d-inline-flex align-items-center justify-content-center">
				<i class="ti ti-calendar-stats fs-4 text-white"></i>
			</span>
			<div>
				<h6 class="fw-bold mb-0 text-dark">Kuota Cuti &amp; Riwayat Izin ({{ $ps['tahun'] }})</h6>
				@if(($ps['total_cuti_kali'] ?? 0) > 0)
					<small class="text-muted">Pernah mengambil cuti <strong>{{ $ps['total_cuti_kali'] }}x</strong> &bull; Sisa kuota tahunan <strong>{{ $ps['sisa_kuota_cuti'] }} hari</strong> &bull; Izin <strong>{{ $ps['total_izin_kali'] }}x</strong></small>
				@else
					<small class="text-muted">Ringkasan jatah cuti tahunan &amp; pengajuan izin Anda</small>
				@endif
			</div>
		</div>
		<div class="d-flex gap-2">
			@if(!empty($dn['can_request_cuti']))
			<a href="{{ route('kepegawaian.cuti.index') }}" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
				<i class="ti ti-calendar-plus me-1"></i> Cuti
			</a>
			@endif
			<a href="{{ route('kepegawaian.perizinan.index') }}" class="btn btn-sm btn-info text-white rounded-pill px-3 fw-semibold">
				<i class="ti ti-file-text me-1"></i> Izin
			</a>
		</div>
	</div>

	{{-- Card 1: Total Cuti Diambil --}}
	<div class="col-6 col-xl-3">
		<div class="card border-0 shadow-sm h-100 mb-0 text-white overflow-hidden" style="background: linear-gradient(135deg, #5d87ff 0%, #3b66f5 100%);">
			<div class="card-body p-3 position-relative">
				<div class="d-flex justify-content-between align-items-start mb-2">
					<span class="fs-2 fw-semibold opacity-75 text-uppercase">Cuti Diambil</span>
					<span class="p-2 rounded-3" style="background: rgba(255,255,255,0.2);"><i class="ti ti-luggage fs-5"></i></span>
				</div>
				<h3 class="fw-bold text-white mb-1">{{ $ps['total_cuti_kali'] }}x <span class="fs-3 fw-normal opacity-75">({{ $ps['total_cuti_hari'] }} hr)</span></h3>
				<div class="fs-1 opacity-75">
					Tambahan non-kuota: <strong>{{ $ps['cuti_tambahan_kali'] }}x</strong>
				</div>
			</div>
		</div>
	</div>

	{{-- Card 2: Sisa Kuota Tahunan --}}
	<div class="col-6 col-xl-3">
		<div class="card border-0 shadow-sm h-100 mb-0 text-white overflow-hidden" style="background: linear-gradient(135deg, #13deb9 0%, #0ea584 100%);">
			<div class="card-body p-3 position-relative">
				<div class="d-flex justify-content-between align-items-start mb-2">
					<span class="fs-2 fw-semibold opacity-75 text-uppercase">Sisa Kuota Cuti</span>
					<span class="p-2 rounded-3" style="background: rgba(255,255,255,0.2);"><i class="ti ti-calendar-check fs-5"></i></span>
				</div>
				<h3 class="fw-bold text-white mb-1">{{ $ps['sisa_kuota_cuti'] }} <span class="fs-3 fw-normal opacity-75">/ {{ $ps['kuota_tahunan'] }} Hari</span></h3>
				<div class="progress mt-2 mb-1" style="height: 5px; background: rgba(255,255,255,0.28);">
					<div class="progress-bar bg-white" style="width: {{ $kuotaPct }}%;"></div>
				</div>
				<div class="fs-1 opacity-75">Terpakai tahun ini: <strong>{{ $ps['cuti_tahunan_hari'] }} hr</strong></div>
			</div>
		</div>
	</div>

	{{-- Card 3: Batas Bulanan --}}
	<div class="col-6 col-xl-3">
		<div class="card border-0 shadow-sm h-100 mb-0 text-white overflow-hidden" style="background: linear-gradient(135deg, #ffae1f 0%, #f5820d 100%);">
			<div class="card-body p-3 position-relative">
				<div class="d-flex justify-content-between align-items-start mb-2">
					<span class="fs-2 fw-semibold opacity-75 text-uppercase">Kuota Bulan Ini</span>
					<span class="p-2 rounded-3" style="background: rgba(255,255,255,0.2);"><i class="ti ti-calendar-time fs-5"></i></span>
				</div>
				<h3 class="fw-bold text-white mb-1">{{ $ps['cuti_tahunan_bulan_ini'] }} <span class="fs-3 fw-normal opacity-75">/ {{ $ps['batas_bulanan'] }} Hari</span></h3>
				<div class="fs-1 opacity-75">
					Sisa jatah bulan ini: <strong>{{ $ps['sisa_kuota_bulan_ini'] }} hr</strong>
				</div>
			</div>
		</div>
	</div>

	{{-- Card 4: Riwayat Izin --}}
	<div class="col-6 col-xl-3">
		<div class="card border-0 shadow-sm h-100 mb-0 text-white overflow-hidden" style="background: linear-gradient(135deg, #49beff 0%, #0284c7 100%);">
			<div class="card-body p-3 position-relative">
				<div class="d-flex justify-content-between align-items-start mb-2">
					<span class="fs-2 fw-semibold opacity-75 text-uppercase">Sudah Izin</span>
					<span class="p-2 rounded-3" style="background: rgba(255,255,255,0.2);"><i class="ti ti-clock-check fs-5"></i></span>
				</div>
				<h3 class="fw-bold text-white mb-1">{{ $ps['total_izin_kali'] }}x <span class="fs-3 fw-normal opacity-75">Izin</span></h3>
				<div class="fs-1 opacity-75">
					{{ $ps['izin_disetujui_kali'] }} Disetujui &bull; {{ $ps['izin_pending_kali'] }} Pending
				</div>
			</div>
		</div>
	</div>
</div>
@endif

<div class="row">
	<div class="col-lg-12 col-xl-8 d-flex align-items-stretch">
		<div class="card w-100 bg-primary-subtle overflow-hidden shadow-none">
			<div class="card-body position-relative">
				<div class="row align-items-center">
					<div class="col-sm-7">
						<div class="d-flex align-items-center mb-7">
							<div class="rounded-circle overflow-hidden me-6 border border-2 border-white shadow-sm">
								<img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=0085db&color=fff' }}"
									alt="user-img" width="45" height="45" style="object-fit: cover;">
							</div>
							<div>
								<h5 class="fw-semibold mb-0 fs-5">Selamat datang kembali,</h5>
								<h5 class="fw-bold mb-0 text-primary">{{ Auth::user()->name }}</h5>
							</div>
						</div>

						<div class="d-flex align-items-center mb-4">
							<div class="border-end pe-4 border-muted border-opacity-20">
								<h3 class="mb-1 fw-bold fs-8 d-flex align-items-center text-primary" id="liveClock">
									00:00:00
								</h3>
								<p class="mb-0 text-muted fs-2"><i class="ti ti-clock me-1"></i> Waktu Server (WIB)</p>
							</div>
							<div class="ps-4">
                                <h3 class="mb-1 fw-semibold fs-5 d-flex align-items-center text-primary text-truncate" style="max-width: 150px;">
                                    {{ request()->header('User-Agent') && str_contains(request()->header('User-Agent'), 'Mobile') ? 'Mobile Device' : 'Desktop Browser' }}
                                </h3>
                                <p class="mb-0 text-muted fs-2"><i class="ti ti-device-laptop me-1"></i> Perangkat</p>
                            </div>
						</div>

						<div class="d-flex align-items-center gap-2">
							<span class="badge bg-white text-primary fw-semibold fs-2 shadow-sm">
								<i class="ti ti-calendar me-1"></i> {{ date('d M Y') }}
							</span>
							
							<span class="badge bg-primary text-white fw-semibold fs-2 shadow-sm">
								{{ Auth::user()->getRoleNames()->first() ?? 'Belum Ada Role' }}
							</span>
						</div>
					</div>

					<div class="col-sm-5 d-none d-sm-block">
						<div class="welcome-bg-img mb-n7 text-end">
							<img src="{{ asset('dist/assets/images/backgrounds/welcome-bg.svg') }}" alt="welcome-img" class="img-fluid" style="width: 180px;">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="col-lg-12 col-xl-4">
        <div class="row">
            <div class="col-sm-6 col-md-3 col-xl-6 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body p-4 text-center">
                        <i id="2fa-icon" class="ti {{ Auth::user()->two_factor_enabled ? 'ti-shield-check text-success' : 'ti-shield-x text-danger' }} fs-7 mb-2"></i>
                        
                        <div class="mt-1 mb-2">
                            <button type="button" id="btn-2fa-toggle" 
                                    class="btn btn-sm {{ Auth::user()->two_factor_enabled ? 'btn-success' : 'btn-secondary' }} fw-bold px-3 shadow-sm">
                                {{ Auth::user()->two_factor_enabled ? '● AKTIF' : '○ OFF' }}
                            </button>
                        </div>
            
                        <p class="mb-0 fs-2 text-muted text-uppercase fw-semibold">2FA Auth</p>
                    </div>
                </div>
            </div> 
    
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
                $(document).ready(function() {
                    
                    $('#btn-2fa-toggle').on('click', function() {
                        let isCurrentlyActive = $(this).text().includes('AKTIF');
                        let judulConfirm = isCurrentlyActive ? 'Nonaktifkan 2FA?' : 'Aktifkan 2FA?';
                        let teksConfirm = isCurrentlyActive 
                            ? 'Apakah Anda yakin ingin mematikan fitur Dua Faktor Autentikasi?' 
                            : 'Sistem akan langsung mengaktifkan 2FA menggunakan Kunci Rahasia Anda.';
                        let warnaTombol = isCurrentlyActive ? '#d33' : '#28a745';
                
                        Swal.fire({
                            title: judulConfirm,
                            text: teksConfirm,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: warnaTombol,
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Ya, Lanjutkan!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                Swal.showLoading();
                                $.ajax({
                                    url: "{{ route('2fa.toggle') }}",
                                    type: "POST",
                                    data: { _token: "{{ csrf_token() }}" },
                                    success: function(response) {
                                        Swal.close();
                                        if (response.status === 'success') {
                                            if (response.two_factor_enabled == 1) {
                                                $('#btn-2fa-toggle').removeClass('btn-secondary').addClass('btn-success').text('● AKTIF');
                                                $('#2fa-icon').removeClass('ti-shield-x text-danger').addClass('ti-shield-check text-success');
                                            } else {
                                                $('#btn-2fa-toggle').removeClass('btn-success').addClass('btn-secondary').text('○ OFF');
                                                $('#2fa-icon').removeClass('ti-shield-check text-success').addClass('ti-shield-x text-danger');
                                            }
                                            Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, timer: 2000, showConfirmButton: false });
                                        } else if (response.status === 'redirect') {
                                            Swal.fire({ icon: 'info', title: 'Setup Diperlukan', text: response.message, confirmButtonText: 'Lanjutkan Ke Setup' }).then(() => {
                                                window.location.href = response.url;
                                            });
                                        }
                                    },
                                    error: function(xhr) {
                                        Swal.close();
                                        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Terjadi kesalahan sistem, silakan coba lagi nanti.' });
                                    }
                                }); 
                            }
                        });
                    });
                });
            </script>
    
            
            <div class="col-sm-6 col-md-3 col-xl-6 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body p-4 text-center">
                        <div id="weather-icon">
                            <iconify-icon icon="solar:cloud-sun-2-line-duotone" class="fs-7 mb-2 text-warning"></iconify-icon>
                        </div>
                        <h4 class="fw-semibold mb-1" id="weather-temp">--°C</h4>
                        <p class="mb-0 fs-2 text-muted text-uppercase" id="weather-desc">Surabaya</p>
                    </div>
                </div>
            </div>
    
            <div class="col-sm-12 col-md-6 col-xl-12 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="fw-semibold mb-0">Jadwal Sholat</h6>
                            <span class="badge bg-primary-subtle text-primary fw-bold" id="next-prayer-name">-</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="ti ti-mosque fs-7 me-3 text-primary"></i>
                            <div>
                                <h3 class="fw-semibold mb-0" id="next-prayer-time">--:--</h3>
                                <p class="mb-0 fs-2 text-muted">Wilayah <span id="user-location">Surabaya & Sekitarnya</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
     
            
        </div>
        
    </div>
    
    <div class="col-12 mb-4">
		<div class="card border-0 shadow-sm overflow-hidden" style="background: linear-gradient(135deg, #fff1f2 0%, #ffffff 100%);">
			<div class="card-body p-4">
				<div class="d-flex align-items-center justify-content-between mb-3">
					<div class="d-flex align-items-center gap-2">
						<div class="p-2 bg-danger-subtle rounded-circle text-danger">
							<i class="ti ti-cake fs-5"></i>
						</div>
						<h5 class="card-title fw-semibold mb-0 text-dark">Ulang Tahun Minggu Ini 🎉</h5>
					</div>
					<span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill fw-semibold" id="count-birthday">0 Orang</span>
				</div>
				
				<!-- Container Daftar Ulang Tahun -->
				<div class="row g-3" id="container-birthday-list">
					<div class="col-12 text-center text-muted py-3">
						<div class="spinner-border spinner-border-sm text-danger me-2" role="status"></div> Memuat data ulang tahun...
					</div>
				</div>
			</div>
		</div>
	</div>
	
    <div class="col-sm-6 col-md-3 col-xl-3 d-flex align-items-stretch">
        <div class="card w-100 shadow-sm border-2 bg-light-primary">
            <div class="card-body p-4 text-center d-flex flex-column justify-content-center align-items-center">
                
                <div class="p-1 bg-white rounded-circle d-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 98px; height: 98px;">
                    <img src="{{ asset('logo-siakad.png') }}" alt="welcome-img" class="img-fluid" style="width: 180px;">
                </div>
                
                <h5 class="fw-semibold mb-2 fs-3 text-dark">SIAKAD CWCU</h5>
                
                <a href="https://siakad.cwcu.ac.id/auth/sso/redirect"  target="_blank"  class="btn btn-sm btn-primary fw-bold px-3 py-2 shadow-sm text-nowrap rounded-2 fs-2 d-inline-flex align-items-center gap-1">
                    BUKA Pintasan <i class="ti ti-arrow-up-right fs-3"></i>
                </a>
                
            </div>
        </div>
    </div>
    <div class="row g-3">
      
        <!-- SSO -->
        <div class="col-sm-6 col-md-3 col-xl-3 d-flex align-items-stretch">
            <div class="card w-100 shadow-sm border-2 bg-light-primary">
                <div class="card-body p-4 text-center d-flex flex-column justify-content-center align-items-center">
                    <div class="p-1 bg-white rounded-circle d-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 98px; height: 98px;">
                        <img src="{{ asset('logo.png') }}" alt="welcome-img" class="img-fluid" style="width: 180px;">
                    </div>
                    <h5 class="fw-semibold mb-2 fs-3 text-dark">SSO CWCU</h5>
                    <a href="https://sso.cwcu.ac.id/" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary fw-bold px-3 py-2 shadow-sm text-nowrap rounded-2 fs-2 d-inline-flex align-items-center gap-1">
                        BUKA Pintasan <i class="ti ti-arrow-up-right fs-3"></i>
                    </a>
                </div>
            </div>
        </div>    
        
        <!-- SISTER Kemdiktisaintek -->
        <div class="col-sm-6 col-md-3 col-xl-3 d-flex align-items-stretch">
            <div class="card w-100 shadow-sm border-2 bg-light-primary">
                <div class="card-body p-4 text-center d-flex flex-column justify-content-center align-items-center">
                    <div class="p-1 bg-white rounded-circle d-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 98px; height: 98px;">
                        <img src="https://sister.kemdiktisaintek.go.id/logo.png" alt="welcome-img" class="img-fluid" style="width: 180px;">
                    </div>
                    <h5 class="fw-semibold mb-2 fs-3 text-dark">SISTER Kemdiktisaintek</h5>
                    <a href="https://sister.kemdiktisaintek.go.id/beranda" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary fw-bold px-3 py-2 shadow-sm text-nowrap rounded-2 fs-2 d-inline-flex align-items-center gap-1">
                        BUKA Pintasan <i class="ti ti-arrow-up-right fs-3"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- BIMA Kemdiktisaintek -->
        <div class="col-sm-6 col-md-3 col-xl-3 d-flex align-items-stretch">
            <div class="card w-100 shadow-sm border-2 bg-light-primary">
                <div class="card-body p-4 text-center d-flex flex-column justify-content-center align-items-center">
                    <div class="p-1 bg-white rounded-circle d-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 98px; height: 98px;">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcReOGbuLMikrbgBlll4mDygHw7xnTEshN-PtppJfB96iYU8LjKv3xhfgKVl&s=10" alt="welcome-img" class="img-fluid" style="width: 180px;">
                    </div>
                    <h5 class="fw-semibold mb-2 fs-3 text-dark">BIMA Kemdiktisaintek</h5>
                    <a href="https://bima.kemdiktisaintek.go.id/" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary fw-bold px-3 py-2 shadow-sm text-nowrap rounded-2 fs-2 d-inline-flex align-items-center gap-1">
                        BUKA Pintasan <i class="ti ti-arrow-up-right fs-3"></i>
                    </a>
                </div>
            </div>
        </div>
    
        <!-- SINTA -->
        <div class="col-sm-6 col-md-3 col-xl-3 d-flex align-items-stretch">
            <div class="card w-100 shadow-sm border-2 bg-light-primary">
                <div class="card-body p-4 text-center d-flex flex-column justify-content-center align-items-center">
                    <div class="p-1 bg-white rounded-circle d-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 98px; height: 98px;">
                        <img src="https://sinta.kemdiktisaintek.go.id/public/assets/img/brand_sinta.png" alt="welcome-img" class="img-fluid" style="width: 180px;">
                    </div>
                    <h5 class="fw-semibold mb-2 fs-3 text-dark">SINTA</h5>
                    <a href="https://sinta.kemdiktisaintek.go.id/" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary fw-bold px-3 py-2 shadow-sm text-nowrap rounded-2 fs-2 d-inline-flex align-items-center gap-1">
                        BUKA Pintasan <i class="ti ti-arrow-up-right fs-3"></i>
                    </a>
                </div>
            </div>
        </div>
    
        <!-- Google Scholar -->
        <div class="col-sm-6 col-md-3 col-xl-3 d-flex align-items-stretch">
            <div class="card w-100 shadow-sm border-2 bg-light-primary">
                <div class="card-body p-4 text-center d-flex flex-column justify-content-center align-items-center">
                    <div class="p-1 bg-white rounded-circle d-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 98px; height: 98px;">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/Google_Scholar_logo.svg/3840px-Google_Scholar_logo.svg.png" alt="welcome-img" class="img-fluid" style="width: 180px;">
                    </div>
                    <h5 class="fw-semibold mb-2 fs-3 text-dark">Google Scholar</h5>
                    <a href="https://scholar.google.com/" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary fw-bold px-3 py-2 shadow-sm text-nowrap rounded-2 fs-2 d-inline-flex align-items-center gap-1">
                        BUKA Pintasan <i class="ti ti-arrow-up-right fs-3"></i>
                    </a>
                </div>
            </div>
        </div>
    
        <!-- Garuda Kemdiktisaintek -->
        <div class="col-sm-6 col-md-3 col-xl-3 d-flex align-items-stretch">
            <div class="card w-100 shadow-sm border-2 bg-light-primary">
                <div class="card-body p-4 text-center d-flex flex-column justify-content-center align-items-center">
                    <div class="p-1 bg-white rounded-circle d-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 98px; height: 98px;">
                        <img src="https://garuda.kemdiktisaintek.go.id/assets/img/garuda-icon.png" alt="welcome-img" class="img-fluid" style="width: 180px;">
                    </div>
                    <h5 class="fw-semibold mb-2 fs-3 text-dark">Garuda Kemdiktisaintek</h5>
                    <a href="https://garuda.kemdiktisaintek.go.id/" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary fw-bold px-3 py-2 shadow-sm text-nowrap rounded-2 fs-2 d-inline-flex align-items-center gap-1">
                        BUKA Pintasan <i class="ti ti-arrow-up-right fs-3"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    
</div>
@endsection

@push('scripts')

<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Fungsi untuk Memuat Daftar Ulang Tahun Minggu Ini
        function loadDashboardBirthdayWidget() {
            $.ajax({
                url: "{{ route('kepegawaian.karyawan.data') }}",
                type: "GET",
                success: function(res) {
                    let karyawanList = res.data || [];
                    let today = new Date();
                    today.setHours(0, 0, 0, 0);

                    let nextWeek = new Date();
                    nextWeek.setDate(today.getDate() + 7);
                    nextWeek.setHours(23, 59, 59, 999);

                    let birthdayList = [];

                    karyawanList.forEach(emp => {
                        if (!emp.tanggal_lahir) return;

                        let bDate = new Date(emp.tanggal_lahir);
                        let currentYearBirthday = new Date(today.getFullYear(), bDate.getMonth(), bDate.getDate());

                        if (currentYearBirthday < today) {
                            currentYearBirthday.setFullYear(today.getFullYear() + 1);
                        }

                        if (currentYearBirthday >= today && currentYearBirthday <= nextWeek) {
                            let diffTime = currentYearBirthday - today;
                            let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                            
                            birthdayList.push({
                                ...emp,
                                diffDays: diffDays,
                                formattedDate: bDate.toLocaleDateString('id-ID', { day: 'numeric', month: 'long' })
                            });
                        }
                    });

                    birthdayList.sort((a, b) => a.diffDays - b.diffDays);
                    $('#count-birthday').text(`${birthdayList.length} Orang`);

                    let html = '';
                    if (birthdayList.length > 0) {
                        birthdayList.forEach(emp => {
                            let fullName = `${emp.first_name} ${emp.last_name || ''}`.trim();
                            let avatar = `https://ui-avatars.com/api/?name=${encodeURIComponent(fullName)}&background=ff4d4f&color=fff`;
                            
                            let statusLabel = '';
                            if (emp.diffDays === 0) {
                                statusLabel = `<span class="badge bg-danger text-white fw-bold animate-pulse">Hari Ini! 🎂</span>`;
                            } else if (emp.diffDays === 1) {
                                statusLabel = `<span class="badge bg-warning text-dark fw-semibold">Besok</span>`;
                            } else {
                                statusLabel = `<span class="badge bg-secondary-subtle text-secondary">Dalam ${emp.diffDays} hari</span>`;
                            }

                            let waButton = '';
                            if (emp.phone) {
                                let cleanPhone = emp.phone.replace(/\D/g, '');
                                if (cleanPhone.startsWith('0')) cleanPhone = '62' + cleanPhone.slice(1);
                                let waText = encodeURIComponent(`Halo ${fullName}, selamat ulang tahun ya! Semoga panjang umur, sehat selalu, dan sukses selalu. 🎉`);
                                waButton = `<a href="https://wa.me/${cleanPhone}?text=${waText}" target="_blank" class="btn btn-sm btn-success-subtle text-success py-1 px-2" title="Kirim Ucapan WA">
                                    <i class="ti ti-brand-whatsapp fs-4"></i>
                                </a>`;
                            }

                            html += `
                            <div class="col-md-4 col-lg-3">
                                <div class="p-3 bg-white rounded-3 border shadow-2xs d-flex align-items-center justify-content-between h-100">
                                    <div class="d-flex align-items-center gap-3 overflow-hidden">
                                        <img src="${avatar}" class="rounded-circle flex-shrink-0" width="42" height="42" />
                                        <div class="text-truncate">
                                            <h6 class="fs-3 fw-semibold mb-0 text-dark text-truncate">${fullName}</h6>
                                            <span class="d-block fs-2 text-muted">${emp.formattedDate}</span>
                                            <div class="mt-1">${statusLabel}</div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>`;
                        });
                    } else {
                        html = `
                        <div class="col-12 text-center text-muted py-3">
                            <p class="mb-0 fs-3">Tidak ada pegawai yang berulang tahun dalam 7 hari ke depan.</p>
                        </div>`;
                    }

                    $('#container-birthday-list').html(html);
                }
            });
        }

        loadDashboardBirthdayWidget();
    });
</script>

<script>
	/**
	 * DASHBOARD UTILITY SCRIPTS
	 * Mengelola Jam, Cuaca, dan Jadwal Sholat secara Real-time & Dinamis
	 */

	// 1. LIVE CLOCK FUNCTION
	function updateClock() {
		const now = new Date();
		const timeString = now.toLocaleTimeString('id-ID', {
			hour: '2-digit',
			minute: '2-digit',
			second: '2-digit',
			hour12: false
		}).replace(/\./g, ':');

		const clockElement = document.getElementById('liveClock');
		if (clockElement) clockElement.textContent = timeString;
	}

	// 2. WEATHER FUNCTION (Open-Meteo API)
	async function fetchWeather(lat = -7.2504, lon = 112.7688) {
		try {
			const response = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current_weather=true`);
			const data = await response.json();
			const tempElement = document.getElementById('weather-temp');
			if (tempElement) tempElement.textContent = Math.round(data.current_weather.temperature) + '°C';
		} catch (error) {
			console.error("Gagal memuat data cuaca:", error);
		}
	}

	// 3. PRAYER TIMES FUNCTION (Aladhan API - Lebih akurat untuk Koordinat)
	async function fetchPrayerTimes(lat = -7.2504, lon = 112.7688) {
		try {
			// Menggunakan Aladhan API karena mendukung koordinat Lat/Lon secara native
			const response = await fetch(`https://api.aladhan.com/v1/timings?latitude=${lat}&longitude=${lon}&method=2`);
			const data = await response.json();
			const timings = data.data.timings;

			const now = new Date().toLocaleTimeString('id-ID', {
				hour12: false
			}).slice(0, 5);

			// Daftar waktu sholat untuk dibandingkan
			const prayers = [{
					name: 'Subuh',
					time: timings.Fajr
				},
				{
					name: 'Dzuhur',
					time: timings.Dhuhr
				},
				{
					name: 'Ashar',
					time: timings.Asr
				},
				{
					name: 'Maghrib',
					time: timings.Maghrib
				},
				{
					name: 'Isya',
					time: timings.Isha
				}
			];

			// Cari sholat terdekat berikutnya
			let next = prayers.find(p => p.time > now) || prayers[0];

			document.getElementById('next-prayer-name').textContent = next.name;
			document.getElementById('next-prayer-time').textContent = next.time;
		} catch (error) {
			console.error("Gagal memuat jadwal sholat:", error);
		}
	}

	// 4. CORE LOCATION DETECTION
	function initDashboardData() {
		// Jalankan Jam segera
		setInterval(updateClock, 1000);
		updateClock();

		if (navigator.geolocation) {
			navigator.geolocation.getCurrentPosition(async (position) => {
				const lat = position.coords.latitude;
				const lon = position.coords.longitude;

				try {
					// Reverse Geocoding untuk nama kota
					const geoResponse = await fetch(`https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${lat}&longitude=${lon}&localityLanguage=id`);
					const geoData = await geoResponse.json();
					const city = geoData.city || geoData.locality || "Sidoarjo"; // Fallback ke lokasi saat ini

					const locElement = document.getElementById('user-location');
					const descElement = document.getElementById('weather-desc');

					if (locElement) locElement.textContent = city + " & Sekitarnya";
					if (descElement) descElement.textContent = city;

					// Update data berdasarkan lokasi user
					fetchWeather(lat, lon);
					fetchPrayerTimes(lat, lon);

				} catch (error) {
					console.error("Gagal sinkronisasi lokasi:", error);
					runDefaultData();
				}
			}, (error) => {
				console.warn("Akses lokasi ditolak, menggunakan lokasi default.");
				runDefaultData();
			});
		} else {
			runDefaultData();
		}
	}

	// Fallback jika GPS mati (Default ke Surabaya sesuai kebutuhan awal Anda)
	function runDefaultData() {
		fetchWeather(); // Default Surabaya
		fetchPrayerTimes(); // Default Surabaya
	}

	// INITIALIZE ON LOAD
	document.addEventListener('DOMContentLoaded', initDashboardData);
</script>
@endpush