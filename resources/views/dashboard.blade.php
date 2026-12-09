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
<style>
	.cwcu-modern-card {
		border-radius: 1.15rem !important;
		position: relative;
		overflow: hidden;
		transition: transform 0.22s ease, box-shadow 0.22s ease;
	}
	.cwcu-modern-card:hover {
		transform: translateY(-2px);
		box-shadow: 0 12px 26px rgba(15, 23, 42, 0.09) !important;
	}
	.cwcu-motif-dots {
		position: absolute;
		inset: 0;
		pointer-events: none;
		background-image: radial-gradient(rgba(255, 255, 255, 0.22) 1.2px, transparent 1.2px);
		background-size: 16px 16px;
		mask-image: linear-gradient(135deg, rgba(0, 0, 0, 0.75) 0%, transparent 72%);
		-webkit-mask-image: linear-gradient(135deg, rgba(0, 0, 0, 0.75) 0%, transparent 72%);
	}
	.cwcu-motif-soft {
		position: absolute;
		top: 0;
		right: 0;
		width: 240px;
		height: 180px;
		pointer-events: none;
		background-image: radial-gradient(rgba(93, 135, 255, 0.16) 1.3px, transparent 1.3px);
		background-size: 14px 14px;
		mask-image: radial-gradient(circle at 100% 0%, rgba(0, 0, 0, 0.9) 0%, transparent 72%);
		-webkit-mask-image: radial-gradient(circle at 100% 0%, rgba(0, 0, 0, 0.9) 0%, transparent 72%);
	}
	.cwcu-glass-chip {
		background: rgba(255, 255, 255, 0.2);
		backdrop-filter: blur(8px);
		border: 1px solid rgba(255, 255, 255, 0.28);
	}
	.cwcu-tap-tile {
		border-radius: 1rem;
		position: relative;
		overflow: hidden;
		border: 1px solid rgba(15, 23, 42, 0.06);
	}
</style>

<div class="row g-3 mb-4">
	<div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2">
		<div class="d-flex align-items-center gap-3">
			<span class="rounded-3 d-inline-flex align-items-center justify-content-center shadow-sm text-white flex-shrink-0" style="width: 40px; height: 40px; background: linear-gradient(135deg, #5d87ff 0%, #6366f1 100%);">
				<iconify-icon icon="solar:calendar-mark-bold-duotone" class="fs-5"></iconify-icon>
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
			<a href="{{ route('kepegawaian.cuti.index') }}" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1 shadow-sm">
				<iconify-icon icon="solar:calendar-add-bold-duotone" class="fs-4"></iconify-icon>
				<span>Cuti</span>
			</a>
			@endif
			<a href="{{ route('kepegawaian.perizinan.index') }}" class="btn btn-sm btn-info text-white rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1 shadow-sm">
				<iconify-icon icon="solar:document-add-bold-duotone" class="fs-4"></iconify-icon>
				<span>Izin</span>
			</a>
		</div>
	</div>

	{{-- Card 1: Total Cuti Diambil --}}
	<div class="col-6 col-xl-3">
		<div class="card border-0 shadow-sm h-100 mb-0 text-white cwcu-modern-card" style="background: linear-gradient(135deg, #4f7cff 0%, #4338ca 100%);">
			<div class="cwcu-motif-dots"></div>
			<svg class="position-absolute bottom-0 end-0" width="120" height="90" viewBox="0 0 120 90" fill="none" style="pointer-events: none; opacity: 0.18;">
				<circle cx="95" cy="75" r="46" fill="white"/>
				<circle cx="55" cy="95" r="32" fill="white"/>
			</svg>
			<div class="card-body p-3 p-md-4 position-relative">
				<div class="d-flex justify-content-between align-items-start mb-2">
					<span class="fs-2 fw-semibold opacity-90 text-uppercase" style="letter-spacing: 0.04em;">Cuti Diambil</span>
					<span class="p-2 rounded-3 cwcu-glass-chip d-inline-flex align-items-center justify-content-center">
						<iconify-icon icon="solar:suitcase-tag-bold-duotone" class="fs-5 text-white"></iconify-icon>
					</span>
				</div>
				<h3 class="fw-bold text-white mb-1">{{ $ps['total_cuti_kali'] }}x <span class="fs-3 fw-normal opacity-75">({{ $ps['total_cuti_hari'] }} hr)</span></h3>
				<div class="fs-1 opacity-90">
					Tambahan non-kuota: <strong>{{ $ps['cuti_tambahan_kali'] }}x</strong>
				</div>
			</div>
		</div>
	</div>

	{{-- Card 2: Sisa Kuota Tahunan --}}
	<div class="col-6 col-xl-3">
		<div class="card border-0 shadow-sm h-100 mb-0 text-white cwcu-modern-card" style="background: linear-gradient(135deg, #10b981 0%, #0d9488 100%);">
			<div class="cwcu-motif-dots"></div>
			<svg class="position-absolute bottom-0 end-0" width="120" height="90" viewBox="0 0 120 90" fill="none" style="pointer-events: none; opacity: 0.18;">
				<path d="M10 90C40 48 76 62 120 18V90H10Z" fill="white"/>
			</svg>
			<div class="card-body p-3 p-md-4 position-relative">
				<div class="d-flex justify-content-between align-items-start mb-2">
					<span class="fs-2 fw-semibold opacity-90 text-uppercase" style="letter-spacing: 0.04em;">Sisa Kuota Cuti</span>
					<span class="p-2 rounded-3 cwcu-glass-chip d-inline-flex align-items-center justify-content-center">
						<iconify-icon icon="solar:calendar-check-bold-duotone" class="fs-5 text-white"></iconify-icon>
					</span>
				</div>
				<h3 class="fw-bold text-white mb-1">{{ $ps['sisa_kuota_cuti'] }} <span class="fs-3 fw-normal opacity-75">/ {{ $ps['kuota_tahunan'] }} Hari</span></h3>
				<div class="progress mt-2 mb-1 rounded-pill" style="height: 6px; background: rgba(255,255,255,0.28);">
					<div class="progress-bar bg-white rounded-pill" style="width: {{ $kuotaPct }}%;"></div>
				</div>
				<div class="fs-1 opacity-90">Terpakai tahun ini: <strong>{{ $ps['cuti_tahunan_hari'] }} hr</strong></div>
			</div>
		</div>
	</div>

	{{-- Card 3: Batas Bulanan --}}
	<div class="col-6 col-xl-3">
		<div class="card border-0 shadow-sm h-100 mb-0 text-white cwcu-modern-card" style="background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%);">
			<div class="cwcu-motif-dots"></div>
			<svg class="position-absolute bottom-0 end-0" width="120" height="90" viewBox="0 0 120 90" fill="none" style="pointer-events: none; opacity: 0.18;">
				<circle cx="105" cy="25" r="34" stroke="white" stroke-width="10"/>
				<circle cx="95" cy="82" r="28" fill="white"/>
			</svg>
			<div class="card-body p-3 p-md-4 position-relative">
				<div class="d-flex justify-content-between align-items-start mb-2">
					<span class="fs-2 fw-semibold opacity-90 text-uppercase" style="letter-spacing: 0.04em;">Kuota Bulan Ini</span>
					<span class="p-2 rounded-3 cwcu-glass-chip d-inline-flex align-items-center justify-content-center">
						<iconify-icon icon="solar:hourglass-line-bold-duotone" class="fs-5 text-white"></iconify-icon>
					</span>
				</div>
				<h3 class="fw-bold text-white mb-1">{{ $ps['cuti_tahunan_bulan_ini'] }} <span class="fs-3 fw-normal opacity-75">/ {{ $ps['batas_bulanan'] }} Hari</span></h3>
				<div class="fs-1 opacity-90">
					Sisa jatah bulan ini: <strong>{{ $ps['sisa_kuota_bulan_ini'] }} hr</strong>
				</div>
			</div>
		</div>
	</div>

	{{-- Card 4: Riwayat Izin --}}
	<div class="col-6 col-xl-3">
		<div class="card border-0 shadow-sm h-100 mb-0 text-white cwcu-modern-card" style="background: linear-gradient(135deg, #06b6d4 0%, #0284c7 100%);">
			<div class="cwcu-motif-dots"></div>
			<svg class="position-absolute bottom-0 end-0" width="120" height="90" viewBox="0 0 120 90" fill="none" style="pointer-events: none; opacity: 0.18;">
				<circle cx="88" cy="70" r="36" fill="white"/>
				<circle cx="114" cy="30" r="20" fill="white"/>
			</svg>
			<div class="card-body p-3 p-md-4 position-relative">
				<div class="d-flex justify-content-between align-items-start mb-2">
					<span class="fs-2 fw-semibold opacity-90 text-uppercase" style="letter-spacing: 0.04em;">Sudah Izin</span>
					<span class="p-2 rounded-3 cwcu-glass-chip d-inline-flex align-items-center justify-content-center">
						<iconify-icon icon="solar:clock-circle-bold-duotone" class="fs-5 text-white"></iconify-icon>
					</span>
				</div>
				<h3 class="fw-bold text-white mb-1">{{ $ps['total_izin_kali'] }}x <span class="fs-3 fw-normal opacity-75">Izin</span></h3>
				<div class="fs-1 opacity-90">
					{{ $ps['izin_disetujui_kali'] }} Disetujui &bull; {{ $ps['izin_pending_kali'] }} Pending
				</div>
			</div>
		</div>
	</div>
</div>
@endif

@if(!empty($absensiDashboard['enabled']))
@php
	$ad = $absensiDashboard;
	$adCampus = $ad['campus'];
	$adWeekly = $ad['weekly'];
	$adToday = $ad['today'];
	$adPersen = min(max($adWeekly['persentase_capaian'] ?? 0, 0), 100);
	$adRadius = 38;
	$adKeliling = 2 * pi() * $adRadius;
	$adOffset = $adKeliling - ($adPersen / 100) * $adKeliling;
@endphp
<div class="row g-3 mb-4" id="dashboard-absensi-section">
	{{-- Kartu Kiri: Absensi Harian GPS Kampus --}}
	<div class="col-lg-7 d-flex align-items-stretch">
		<div class="card border-0 shadow-sm w-100 mb-0 cwcu-modern-card bg-white">
			<div class="cwcu-motif-soft"></div>
			<div style="height: 4px; background: linear-gradient(90deg, #4f7cff 0%, #10b981 50%, #f59e0b 100%);"></div>

			<div class="card-body p-4 position-relative d-flex flex-column justify-content-between">
				<div>
					{{-- Header Minimalis --}}
					<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
						<div class="d-flex align-items-center gap-3">
							<span class="rounded-3 d-inline-flex align-items-center justify-content-center text-white shadow-sm flex-shrink-0" style="width: 44px; height: 44px; background: linear-gradient(135deg, #4f7cff 0%, #06b6d4 100%);">
								<iconify-icon icon="solar:map-point-wave-bold-duotone" class="fs-6"></iconify-icon>
							</span>
							<div>
								<h5 class="fw-bold mb-0 text-dark">Absensi Harian Kampus</h5>
								<small class="text-muted d-flex flex-wrap align-items-center gap-1">
									<a href="{{ $adCampus['maps_url'] }}" target="_blank" rel="noopener noreferrer" class="fw-semibold text-primary text-decoration-none d-inline-flex align-items-center gap-1">
										<span>{{ $adCampus['name'] }}</span>
										<iconify-icon icon="solar:square-top-down-line-duotone" class="fs-3"></iconify-icon>
									</a>
									<span>&bull; Radius maks. <strong>{{ $adCampus['max_radius_meters'] }} m</strong></span>
								</small>
							</div>
						</div>
						<span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1">
							<iconify-icon icon="solar:calendar-date-bold-duotone" class="fs-4"></iconify-icon>
							<span>{{ $adToday['tanggal'] }}</span>
						</span>
					</div>

					@if(empty($ad['has_karyawan']))
						<div class="alert alert-warning border-0 rounded-3 mb-0 d-flex flex-wrap align-items-center justify-content-between gap-3">
							<div class="d-flex align-items-center gap-2">
								<iconify-icon icon="solar:danger-triangle-bold-duotone" class="fs-5 text-warning flex-shrink-0"></iconify-icon>
								<span>Akun Anda belum terhubung dengan data Karyawan. Silakan klaim profil pegawai terlebih dahulu untuk menggunakan absensi dan memantau jam kerja minggu ini.</span>
							</div>
							<a href="{{ route('portal.slip.index') }}" class="btn btn-sm btn-warning rounded-pill px-3 fw-semibold">
								Klaim Profil Pegawai
							</a>
						</div>
					@else
						{{-- Bar Status GPS Rapi Satu Baris --}}
						<div id="absensi-gps-alert" class="alert alert-info border-0 rounded-3 py-2 px-3 mb-3 d-flex align-items-center justify-content-between gap-3">
							<div class="d-flex align-items-center gap-2 min-w-0">
								<div class="spinner-border spinner-border-sm flex-shrink-0" role="status" id="gps-spinner"></div>
								<iconify-icon id="gps-status-icon" icon="solar:gps-bold-duotone" class="fs-5 flex-shrink-0 d-none"></iconify-icon>
								<div class="min-w-0">
									<div class="fw-semibold text-truncate" id="gps-status-title">Mendeteksi lokasi GPS Anda...</div>
									<small id="gps-status-detail" class="d-block opacity-75">Memeriksa jarak dari titik kampus...</small>
								</div>
							</div>
							<button type="button" id="btn-refresh-gps" class="btn btn-sm btn-light rounded-pill px-3 fw-semibold flex-shrink-0 shadow-2xs d-inline-flex align-items-center gap-1 border">
								<iconify-icon icon="solar:refresh-circle-bold-duotone" class="fs-4 text-primary"></iconify-icon>
								<span>Perbarui GPS</span>
							</button>
						</div>

						{{-- Grid Masuk & Keluar Bermotif --}}
						<div class="row g-3">
							<div class="col-sm-6">
								<div class="cwcu-tap-tile p-3 h-100 d-flex flex-column justify-content-between" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.08) 0%, rgba(13, 148, 136, 0.03) 100%);">
									<svg class="position-absolute bottom-0 end-0" width="84" height="68" viewBox="0 0 84 68" fill="none" style="pointer-events: none; opacity: 0.16;">
										<circle cx="68" cy="56" r="32" fill="#10b981"/>
									</svg>
									<div class="position-relative d-flex align-items-center justify-content-between mb-3">
										<div>
											<small class="text-muted fw-semibold text-uppercase d-block" style="letter-spacing: 0.04em;">Absen Masuk</small>
											<span id="today-masuk-badge" class="badge {{ $adToday['has_masuk'] ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} rounded-pill fs-3 fw-bold px-3 py-1 mt-1">
												{{ $adToday['jam_masuk'] ? $adToday['jam_masuk'] : 'Belum Tap' }}
											</span>
										</div>
										<span class="rounded-circle p-2 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center">
											<iconify-icon icon="solar:login-3-bold-duotone" class="fs-5"></iconify-icon>
										</span>
									</div>
									<button type="button"
										id="btn-absen-masuk"
										data-type="Masuk"
										class="btn btn-success rounded-pill fw-semibold w-100 d-inline-flex align-items-center justify-content-center gap-2 btn-absen-dashboard shadow-sm position-relative"
										disabled>
										<iconify-icon icon="solar:check-circle-bold-duotone" class="fs-5"></iconify-icon>
										<span>Tap Absen Masuk</span>
									</button>
								</div>
							</div>

							<div class="col-sm-6">
								<div class="cwcu-tap-tile p-3 h-100 d-flex flex-column justify-content-between" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.10) 0%, rgba(234, 88, 12, 0.03) 100%);">
									<svg class="position-absolute bottom-0 end-0" width="84" height="68" viewBox="0 0 84 68" fill="none" style="pointer-events: none; opacity: 0.16;">
										<circle cx="68" cy="56" r="32" fill="#f59e0b"/>
									</svg>
									<div class="position-relative d-flex align-items-center justify-content-between mb-3">
										<div>
											<small class="text-muted fw-semibold text-uppercase d-block" style="letter-spacing: 0.04em;">Absen Keluar</small>
											<span id="today-keluar-badge" class="badge {{ $adToday['has_keluar'] ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary' }} rounded-pill fs-3 fw-bold px-3 py-1 mt-1">
												{{ $adToday['jam_keluar'] ? $adToday['jam_keluar'] : 'Belum Tap' }}
											</span>
										</div>
										<span class="rounded-circle p-2 bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center">
											<iconify-icon icon="solar:logout-3-bold-duotone" class="fs-5"></iconify-icon>
										</span>
									</div>
									<button type="button"
										id="btn-absen-keluar"
										data-type="Keluar"
										class="btn btn-warning text-dark rounded-pill fw-semibold w-100 d-inline-flex align-items-center justify-content-center gap-2 btn-absen-dashboard shadow-sm position-relative"
										disabled>
										<iconify-icon icon="solar:clock-square-bold-duotone" class="fs-5"></iconify-icon>
										<span>Tap Absen Keluar</span>
									</button>
								</div>
							</div>
						</div>
					@endif
				</div>

				@if(!empty($ad['has_karyawan']))
					<div id="absensi-complete-badge" class="mt-3 pt-2 border-top d-flex align-items-center justify-content-between {{ $adToday['is_complete'] ? '' : 'd-none' }}">
						<span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1">
							<iconify-icon icon="solar:verified-check-bold-duotone" class="fs-4"></iconify-icon>
							<span>Absensi Masuk &amp; Keluar hari ini sudah lengkap</span>
						</span>
					</div>
				@endif
			</div>
		</div>
	</div>

	{{-- Kartu Kanan: Total Jam Kerja Minggu Ini (Colorful Gradient + Abstract Wave Motif) --}}
	<div class="col-lg-5 d-flex align-items-stretch">
		<div class="card border-0 shadow-sm w-100 mb-0 text-white cwcu-modern-card" style="background: linear-gradient(135deg, #4f46e5 0%, #2563eb 52%, #06b6d4 100%);">
			<div class="cwcu-motif-dots"></div>
			<svg class="position-absolute bottom-0 start-0 w-100" viewBox="0 0 420 120" fill="none" preserveAspectRatio="none" style="height: 110px; pointer-events: none; opacity: 0.16;">
				<path d="M0 78C72 34 150 92 225 56C296 22 362 58 420 30V120H0V78Z" fill="white"/>
				<path d="M0 95C88 64 176 110 264 78C334 52 382 74 420 60V120H0V95Z" fill="white"/>
			</svg>

			<div class="card-body p-4 position-relative d-flex flex-column justify-content-between">
				<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
					<span class="text-uppercase fw-semibold fs-2 opacity-90" style="letter-spacing: 0.05em;">
						Total Jam Kerja Minggu Ini
					</span>
					<span class="badge rounded-pill cwcu-glass-chip text-white px-3 py-1 fw-semibold">
						Target {{ $adWeekly['target_jam'] }} Jam
					</span>
				</div>

				<div class="d-flex align-items-center gap-3 my-2">
					<div class="position-relative d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 92px; height: 92px;">
						<svg width="92" height="92" viewBox="0 0 92 92" style="transform: rotate(-90deg);">
							<circle cx="46" cy="46" r="{{ $adRadius }}" fill="transparent" stroke="rgba(255, 255, 255, 0.25)" stroke-width="8"></circle>
							<circle id="weekly-progress-circle"
								cx="46" cy="46" r="{{ $adRadius }}"
								fill="transparent"
								stroke="#ffffff"
								stroke-width="8"
								stroke-linecap="round"
								stroke-dasharray="{{ round($adKeliling, 2) }}"
								stroke-dashoffset="{{ round($adOffset, 2) }}"
								style="transition: stroke-dashoffset 0.6s ease;">
							</circle>
						</svg>
						<div class="position-absolute text-center">
							<span class="fw-bold text-white fs-4" id="weekly-progress-percent">{{ $adPersen }}%</span>
						</div>
					</div>

					<div class="flex-grow-1 min-w-0">
						<h2 class="fw-bold text-white mb-1" id="weekly-hours-text">{{ $adWeekly['format_jam_kerja'] }}</h2>
						<div class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill cwcu-glass-chip fs-2">
							<iconify-icon icon="solar:calendar-minimalistic-bold-duotone" class="fs-3"></iconify-icon>
							<span>{{ $adWeekly['periode_label'] }}</span>
						</div>
					</div>
				</div>

				<div class="mt-3 pt-3 border-top border-white border-opacity-25 d-flex align-items-center justify-content-between gap-2">
					<small class="opacity-90">Akumulasi tap Masuk &amp; Keluar minggu berjalan</small>
					<button type="button" class="btn btn-sm rounded-pill cwcu-glass-chip text-white px-3 fw-semibold d-inline-flex align-items-center gap-1 flex-shrink-0" data-bs-toggle="collapse" data-bs-target="#dashboardAbsensiRincian" aria-expanded="false">
						<iconify-icon icon="solar:list-check-bold-duotone" class="fs-4"></iconify-icon>
						<span>Rincian</span>
					</button>
				</div>

				<div class="collapse mt-3" id="dashboardAbsensiRincian">
					<div class="table-responsive bg-white text-dark rounded-3 shadow-sm p-2">
						<table class="table table-sm table-hover align-middle mb-0 fs-2">
							<thead class="table-light">
								<tr>
									<th>Tanggal</th>
									<th>Masuk</th>
									<th>Keluar</th>
									<th>Durasi</th>
								</tr>
							</thead>
							<tbody id="weekly-rincian-tbody">
								@forelse($adWeekly['rincian_harian'] as $row)
									<tr>
										<td class="fw-semibold">{{ $row['tanggal'] }}</td>
										<td><span class="badge bg-success-subtle text-success">{{ $row['masuk'] }}</span></td>
										<td><span class="badge bg-warning-subtle text-warning">{{ $row['keluar'] }}</span></td>
										<td><strong class="text-primary">{{ $row['durasi'] }}</strong></td>
									</tr>
								@empty
									<tr>
										<td colspan="4" class="text-center text-muted py-2 fst-italic">Belum ada pasangan tap Masuk &amp; Keluar minggu ini.</td>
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

@if(!empty($absensiDashboard['enabled']) && !empty($absensiDashboard['has_karyawan']))
<script>
document.addEventListener('DOMContentLoaded', function () {
    const campusLat = {{ (float) $absensiDashboard['campus']['latitude'] }};
    const campusLon = {{ (float) $absensiDashboard['campus']['longitude'] }};
    const maxRadius = {{ (int) $absensiDashboard['campus']['max_radius_meters'] }};
    const tapUrl = "{{ route('dashboard.absensi.tap') }}";
    const csrfToken = "{{ csrf_token() }}";
    const circleCircumference = {{ round(2 * pi() * 38, 2) }};

    let todayState = @json($absensiDashboard['today']);
    let currentLocation = {
        valid: false,
        inRadius: false,
        lat: null,
        lon: null,
        accuracy: null,
        distance: null
    };

    const gpsAlert = document.getElementById('absensi-gps-alert');
    const gpsSpinner = document.getElementById('gps-spinner');
    const gpsStatusIcon = document.getElementById('gps-status-icon');
    const gpsTitle = document.getElementById('gps-status-title');
    const gpsDetail = document.getElementById('gps-status-detail');
    const btnRefreshGps = document.getElementById('btn-refresh-gps');
    const btnMasuk = document.getElementById('btn-absen-masuk');
    const btnKeluar = document.getElementById('btn-absen-keluar');
    const completeBadge = document.getElementById('absensi-complete-badge');
    const masukBadge = document.getElementById('today-masuk-badge');
    const keluarBadge = document.getElementById('today-keluar-badge');

    function toRad(deg) {
        return deg * (Math.PI / 180);
    }

    function haversineMeters(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = toRad(lat2 - lat1);
        const dLon = toRad(lon2 - lon1);
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
            Math.sin(dLon / 2) * Math.sin(dLon / 2);
        return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    }

    function updateButtonsAndBadges() {
        if (masukBadge) {
            masukBadge.textContent = todayState.jam_masuk ? todayState.jam_masuk : 'Belum Tap';
            masukBadge.className = 'badge rounded-pill fs-3 fw-bold px-3 py-1 mt-1 ' +
                (todayState.has_masuk ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary');
        }
        if (keluarBadge) {
            keluarBadge.textContent = todayState.jam_keluar ? todayState.jam_keluar : 'Belum Tap';
            keluarBadge.className = 'badge rounded-pill fs-3 fw-bold px-3 py-1 mt-1 ' +
                (todayState.has_keluar ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary');
        }
        if (completeBadge) {
            completeBadge.classList.toggle('d-none', !todayState.is_complete);
        }

        const allowGeo = currentLocation.valid && currentLocation.inRadius;
        if (btnMasuk) {
            btnMasuk.disabled = !(allowGeo && todayState.can_tap_masuk);
        }
        if (btnKeluar) {
            btnKeluar.disabled = !(allowGeo && todayState.can_tap_keluar);
        }
    }

    function updateWeeklyWidget(weekly) {
        if (!weekly) return;
        const hoursEl = document.getElementById('weekly-hours-text');
        const percentEl = document.getElementById('weekly-progress-percent');
        const circleEl = document.getElementById('weekly-progress-circle');
        const tbodyEl = document.getElementById('weekly-rincian-tbody');

        const pct = Math.min(Math.max(Number(weekly.persentase_capaian || 0), 0), 100);
        if (hoursEl) hoursEl.textContent = weekly.format_jam_kerja || '0 Jam 0 Menit';
        if (percentEl) percentEl.textContent = pct + '%';
        if (circleEl) {
            const offset = circleCircumference - (pct / 100) * circleCircumference;
            circleEl.setAttribute('stroke-dashoffset', offset.toFixed(2));
        }

        if (tbodyEl) {
            const rows = weekly.rincian_harian || [];
            if (rows.length === 0) {
                tbodyEl.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-2 fst-italic">Belum ada pasangan tap Masuk &amp; Keluar minggu ini.</td></tr>';
            } else {
                tbodyEl.innerHTML = rows.map(function (r) {
                    return `<tr>
                        <td class="fw-semibold">${r.tanggal}</td>
                        <td><span class="badge bg-success-subtle text-success">${r.masuk}</span></td>
                        <td><span class="badge bg-warning-subtle text-warning">${r.keluar}</span></td>
                        <td><strong class="text-primary">${r.durasi}</strong></td>
                    </tr>`;
                }).join('');
            }
        }
    }

    function setGpsAlert(variant, loading, title, detail) {
        if (!gpsAlert) return;
        gpsAlert.className = `alert alert-${variant} border-0 rounded-3 py-2 px-3 mb-3 d-flex flex-wrap flex-sm-nowrap align-items-center justify-content-between gap-3`;
        if (gpsSpinner) gpsSpinner.classList.toggle('d-none', !loading);
        if (gpsStatusIcon) {
            gpsStatusIcon.classList.toggle('d-none', loading);
            const iconMap = {
                success: 'solar:check-circle-bold-duotone',
                danger: 'solar:close-circle-bold-duotone',
                warning: 'solar:danger-triangle-bold-duotone',
                info: 'solar:gps-bold-duotone'
            };
            gpsStatusIcon.setAttribute('icon', iconMap[variant] || 'solar:gps-bold-duotone');
        }
        if (gpsTitle) gpsTitle.textContent = title;
        if (gpsDetail) gpsDetail.textContent = detail;
    }

    function refreshAbsensiGps() {
        currentLocation.valid = false;
        currentLocation.inRadius = false;
        updateButtonsAndBadges();

        if (!navigator.geolocation) {
            setGpsAlert('danger', false, 'Browser tidak mendukung GPS', 'Gunakan browser modern yang mendukung Geolocation untuk melakukan absensi.');
            return;
        }

        setGpsAlert('info', true, 'Mendeteksi lokasi GPS Anda...', 'Mohon tunggu, memeriksa jarak dari titik kampus...');

        navigator.geolocation.getCurrentPosition(
            function (pos) {
                const lat = pos.coords.latitude;
                const lon = pos.coords.longitude;
                const accuracy = pos.coords.accuracy || 0;
                const distance = Math.round(haversineMeters(campusLat, campusLon, lat, lon));
                const inRadius = distance <= maxRadius;

                currentLocation = {
                    valid: true,
                    inRadius: inRadius,
                    lat: lat,
                    lon: lon,
                    accuracy: accuracy,
                    distance: distance
                };

                if (inRadius) {
                    setGpsAlert(
                        'success',
                        false,
                        `Lokasi Terverifikasi: ${distance} meter dari kampus (Maks. ${maxRadius} m)`,
                        `Koordinat: ${lat.toFixed(6)}, ${lon.toFixed(6)} (Akurasi ±${Math.round(accuracy)} m). Tombol absen siap digunakan.`
                    );
                } else {
                    setGpsAlert(
                        'danger',
                        false,
                        `Di Luar Radius Kampus: ±${distance} meter (Maks. ${maxRadius} m)`,
                        `Absensi tidak dapat dilakukan di luar area kampus. Mendekatlah ke titik kampus lalu klik Perbarui GPS.`
                    );
                }

                updateButtonsAndBadges();
            },
            function (err) {
                let reason = 'Izin lokasi ditolak atau GPS tidak aktif.';
                if (err && err.code === 2) reason = 'Sinyal lokasi tidak tersedia saat ini.';
                if (err && err.code === 3) reason = 'Waktu deteksi GPS habis (timeout).';

                setGpsAlert(
                    'warning',
                    false,
                    'Lokasi GPS Belum Terdeteksi',
                    `${reason} Aktifkan izin lokasi browser lalu tekan Perbarui GPS.`
                );
                updateButtonsAndBadges();
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    }

    if (btnRefreshGps) {
        btnRefreshGps.addEventListener('click', refreshAbsensiGps);
    }

    document.querySelectorAll('.btn-absen-dashboard').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const type = btn.getAttribute('data-type');
            if (!currentLocation.valid || !currentLocation.inRadius) {
                Swal.fire('Lokasi Di Luar Jangkauan', `Pastikan GPS aktif dan Anda berada dalam radius ${maxRadius} meter dari kampus.`, 'warning');
                return;
            }

            Swal.fire({
                title: `Konfirmasi Absen ${type}`,
                text: `Jarak Anda saat ini sekitar ${currentLocation.distance} meter dari kampus. Catat Absen ${type} sekarang?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: `Ya, Absen ${type}`,
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (!result.isConfirmed) return;

                Swal.showLoading();
                fetch(tapUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        type_absen: type,
                        latitude: currentLocation.lat,
                        longitude: currentLocation.lon,
                        accuracy: currentLocation.accuracy
                    })
                })
                .then(async function (res) {
                    const data = await res.json();
                    if (!res.ok) {
                        throw new Error(data.message || 'Gagal mencatat absensi.');
                    }
                    return data;
                })
                .then(function (data) {
                    if (data.today) todayState = data.today;
                    if (data.weekly) updateWeeklyWidget(data.weekly);
                    updateButtonsAndBadges();
                    Swal.fire('Berhasil!', data.message, 'success');
                })
                .catch(function (err) {
                    Swal.fire('Gagal Absen', err.message || 'Terjadi kesalahan saat menyimpan absensi.', 'error');
                });
            });
        });
    });

    updateButtonsAndBadges();
    refreshAbsensiGps();
});
</script>
@endif
@endpush