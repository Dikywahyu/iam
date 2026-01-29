<header class="topbar">
    <div class="with-vertical">
        <nav class="navbar navbar-expand-lg p-0">
            <ul class="navbar-nav">
                <li class="nav-item nav-icon-hover-bg rounded-circle ms-n2">
                    <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
                <li class="nav-item nav-icon-hover-bg rounded-circle d-none d-lg-flex">
                    <a class="nav-link" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <i class="ti ti-search"></i>
                    </a>
                </li>
            </ul>

            <div class="d-block d-lg-none py-4">
                <a href="{{ route('dashboard') }}" class="text-nowrap logo-img">
                    <img src="{{ asset('adm/assets/images/logos/logo(1).png') }}" class="dark-logo" alt="Logo-Dark" />
                    <img src="{{ asset('adm/assets/images/logos/logo(1).png') }}" class="light-logo" alt="Logo-light" />
                </a>
            </div>
            <a class="navbar-toggler nav-icon-hover-bg rounded-circle p-0 mx-0 border-0" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="ti ti-dots fs-7"></i>
            </a>
            <div
                class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="d-flex align-items-center justify-content-between">

                    <ul
                        class="navbar-nav flex-row ms-auto align-items-center justify-content-center">

                        <li class="nav-item nav-icon-hover-bg rounded-circle">
                            <a class="nav-link moon dark-layout" href="javascript:void(0)">
                                <i class="ti ti-moon moon"></i>
                            </a>
                            <a class="nav-link sun light-layout" href="javascript:void(0)">
                                <i class="ti ti-sun sun"></i>
                            </a>
                        </li>


                        <li class="nav-item nav-icon-hover-bg rounded-circle dropdown">
                            <a class="nav-link position-relative" href="javascript:void(0)" id="drop2" aria-expanded="false">
                                <i class="ti ti-bell-ringing"></i>
                                @if(auth()->user()->unreadNotifications->isNotEmpty())
                                <div class="notification bg-primary rounded-circle"></div>
                                @endif
                            </a>
                            <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                                <div class="d-flex align-items-center justify-content-between py-3 px-7">
                                    <h5
                                        class="mb-0 fs-5 fw-semibold">
                                        Notifications
                                    </h5>
                                    <span class="badge text-bg-primary rounded-4 px-3 py-1 lh-sm">{{ auth()->user()->unreadNotifications->count() }} new</span>
                                </div>
                                <div class="message-body" data-simplebar>
                                    @foreach(auth()->user()->unreadNotifications as $notification)

                                    {{-- =============================================== --}}
                                    {{-- 1. NOTIFIKASI BERITA POST (Kunci: 'berita_id') --}}
                                    {{-- =============================================== --}}
                                    @if(isset($notification->data['berita_id']))
                                    <a href="{{ route('liputan.berita', $notification->data['slug']) }}" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            <span class="d-flex align-items-center justify-content-center bg-light-primary rounded-circle" style="width: 48px; height: 48px;">
                                                <i class="ti ti-news text-primary fs-6"></i>
                                            </span>
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? 'Notifikasi Berita Baru' }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ $notification->data['message'] }}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>

                                    {{-- ======================================================== --}}
                                    {{-- 2. NOTIFIKASI UPDATE STATUS PENGADAAN (Kunci: new_status ADA) --}}
                                    {{-- ======================================================== --}}
                                    @elseif(isset($notification->data['pengadaan_hashid']) && isset($notification->data['new_status']))
                                    {{-- Menggunakan route detail pengadaan jika ada, atau URL umum jika tidak --}}
                                    <a href="{{ isset($notification->data['url']) ? $notification->data['url'] : url('getsarpras/pengadaan') }}" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            {{-- Ikon & warna berdasarkan status/tipe yang dikirim dari controller --}}
                                            <span class="d-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background-color: {{ $notification->data['new_status'] == 'Selesai' ? 'rgba(28, 187, 86, 0.1)' : ($notification->data['new_status'] == 'Ditolak' ? 'rgba(239, 68, 68, 0.1)' : 'rgba(102, 117, 255, 0.1)') }};">
                                                <i class="{{ $notification->data['icon_class'] ?? 'ti ti-bell text-info fs-6' }}" style="color: {{ $notification->data['new_status'] == 'Selesai' ? '#1cbb56' : ($notification->data['new_status'] == 'Ditolak' ? '#ef4444' : '#6675ff') }} !important;"></i>
                                            </span>
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? 'Status Pengadaan Diperbarui' }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {!! $notification->data['message'] !!}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>

                                    {{-- ======================================================== --}}
                                    {{-- 3. NOTIFIKASI PERMINTAAN PENGADAAN BARU (Kunci: pengadaan_hashid, tanpa new_status) --}}
                                    {{-- ======================================================== --}}
                                    @elseif(isset($notification->data['pengadaan_hashid']) && !isset($notification->data['new_status']))
                                    {{-- Ini adalah notifikasi pengajuan baru (NewPengadaanRequest) --}}
                                    <a href="{{ isset($notification->data['url']) ? $notification->data['url'] : url('getsarpras/pengadaan') }}" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            {{-- Ikon Pengadaan Baru (Shopping Cart) --}}
                                            <span class="d-flex align-items-center justify-content-center bg-light-info rounded-circle" style="width: 48px; height: 48px;">
                                                <i class="ti ti-shopping-cart text-info fs-6"></i>
                                            </span>
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? 'Permintaan Pengadaan' }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {!! $notification->data['message'] !!}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>

                                    {{-- ======================================================== --}}
                                    {{-- 4. NOTIFIKASI TRANSAKSI PEMUSNAHAN (Kunci: 'pemusnahan_hashid') --}}
                                    {{-- * Termasuk Permintaan Baru dan Konfirmasi * --}}
                                    {{-- ======================================================== --}}
                                    @elseif(isset($notification->data['pemusnahan_hashid']))
                                    {{-- Kita deteksi jika ada kunci 'type' untuk membedakan sukses konfirmasi --}}
                                    @php
                                    $isConfirmed = isset($notification->data['type']) && $notification->data['type'] == 'success_pemusnahan';
                                    $iconClass = $isConfirmed ? 'ti ti-check text-success fs-6' : 'ti ti-trash text-danger fs-6';
                                    $bgColor = $isConfirmed ? 'bg-light-success' : 'bg-light-danger';
                                    @endphp
                                    <a href="{{ isset($notification->data['url']) ? $notification->data['url'] : url('getsarpras/pemusnahan') }}" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            <span class="d-flex align-items-center justify-content-center {{ $bgColor }} rounded-circle" style="width: 48px; height: 48px;">
                                                <i class="{{ $iconClass }}"></i>
                                            </span>
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? ($isConfirmed ? 'Pemusnahan Selesai' : 'Permintaan Pemusnahan') }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {!! $notification->data['message'] !!}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>
                                    {{-- ======================================================== --}}
                                    {{-- 4. NOTIFIKASI PERINGATAN KONDISI ASET (Kunci: 'type' = 'condition_warning') --}}
                                    {{-- ======================================================== --}}
                                    @elseif(isset($notification->data['type']) && $notification->data['type'] == 'condition_warning')
                                    <a href="{{ isset($notification->data['url']) ? $notification->data['url'] : 'javascript:void(0)' }}" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            <span class="d-flex align-items-center justify-content-center bg-light-warning rounded-circle" style="width: 48px; height: 48px;">
                                                <i class="ti ti-alert-triangle text-warning fs-6"></i>
                                            </span>
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? 'Peringatan Aset Rusak' }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {!! $notification->data['message'] !!}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>
                                    {{-- =============================================== --}}
                                    {{-- 5. NOTIFIKASI LAIN/DEFAULT --}}
                                    {{-- =============================================== --}}
                                    @else
                                    {{-- Tampilkan notifikasi yang tidak teridentifikasi --}}
                                    <a href="javascript:void(0)" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            {{-- Ikon Default --}}
                                            <img src="{{ asset(optional(App\Models\User::find($notification->data['user_id'] ?? null))->profile_photo) ?? asset('adm/assets/images/profile/user-1.jpg') }}" alt="user" class="rounded-circle" width="48" height="48" />
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? 'Notifikasi Lain' }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ $notification->data['message'] ?? 'Periksa Log Notifikasi.' }}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>
                                    @endif
                                    @endforeach
                                </div>
                                <div class="py-6 px-7 mb-1">
                                    <button
                                        class="btn btn-outline-primary w-100 js-mark-all-as-read">
                                        Tandai Semua Sudah Terbaca
                                    </button>
                                </div>
                            </div>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link pe-0" href="javascript:void(0)" id="drop1" aria-expanded="false">
                                <div
                                    class="d-flex align-items-center">
                                    <div
                                        class="user-profile-img">
                                        <img src="{{ asset(auth()->user()->profile_photo ?? 'adm/assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="35" height="35" alt="modernize-img" />
                                    </div>
                                </div>
                            </a>
                            <div
                                class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop1">
                                <div
                                    class="profile-dropdown position-relative" data-simplebar>
                                    <div class="py-3 px-7 pb-0">
                                        <h5
                                            class="mb-0 fs-5 fw-semibold">
                                            User Profile
                                        </h5>
                                    </div>
                                    <div
                                        class="d-flex align-items-center py-9 mx-7 border-bottom">
                                        <img src="{{ asset(auth()->user()->profile_photo ?? 'adm/assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="80" height="80" alt="modernize-img" />
                                        <div class="ms-3">
                                            <h5
                                                class="mb-1 fs-3">
                                                {{ auth()->user()->name  }}
                                            </h5>
                                            <span class="mb-1 d-block">{{ auth()->user()->getRoleNames()->first() }}</span>
                                            <p
                                                class="mb-0 d-flex align-items-center gap-2">
                                                <i class="ti ti-mail fs-4"></i>
                                                {{ auth()->user()->email }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="message-body">
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#editProfileModal" class="py-8 px-7 mt-8 d-flex align-items-center">
                                            <span class="d-flex align-items-center justify-content-center text-bg-light rounded-1 p-6">
                                                <img src="{{ asset('adm/assets/images/svgs/icon-account.svg') }}" alt="modernize-img" width="24" height="24" />
                                            </span>
                                            <div
                                                class="w-100 ps-3">
                                                <h6
                                                    class="mb-1 fs-3 fw-semibold lh-base">
                                                    My Profile
                                                </h6>
                                                <span class="fs-2 d-block text-body-secondary">Profile
                                                    Settings</span>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#editAccountModal" class="py-8 px-7 d-flex align-items-center">
                                            <span class="d-flex align-items-center justify-content-center text-bg-light rounded-1 p-6">
                                                <img src="{{ asset('adm/assets/images/svgs/icon-tasks.svg') }}" alt="modernize-img" width="24" height="24" />
                                            </span>
                                            <div class="w-100 ps-3">
                                                <h6 class="mb-1 fs-3 fw-semibold lh-base">
                                                    Account
                                                </h6>
                                                <span class="fs-2 d-block text-body-secondary">Name & Email</span>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#editCredentialModal" class="py-8 px-7 d-flex align-items-center">
                                            <span class="d-flex align-items-center justify-content-center text-bg-light rounded-1 p-6">
                                                <img src="{{ asset('adm/assets/images/svgs/icon-dd-lifebuoy.svg') }}" alt="modernize-img" width="24" height="24" />
                                            </span>
                                            <div class="w-100 ps-3">
                                                <h6 class="mb-1 fs-3 fw-semibold lh-base">
                                                    Credential
                                                </h6>
                                                <span class="fs-2 d-block text-body-secondary">User & Password</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="d-grid py-4 px-7 pt-8">

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-outline-primary">Log Out</a>
                                    </div>
                                </div>
                            </div>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
        <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="mobilenavbar" aria-labelledby="offcanvasWithBothOptionsLabel">
            <nav class="sidebar-nav scroll-sidebar">
                <div
                    class="offcanvas-header justify-content-between">
                    <img src="{{ asset('adm/assets/images/logos/favicon.ico') }}" alt="modernize-img" class="img-fluid" />
                    <button
                        type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
            </nav>
        </div>
    </div>
    <div class="app-header with-horizontal">
        <nav
            class="navbar navbar-expand-xl container-fluid p-0">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item nav-icon-hover-bg rounded-circle d-flex d-xl-none ms-n2">
                    <a class="nav-link sidebartoggler" id="sidebarCollapse" href="javascript:void(0)">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-xl-block">
                    <a href="{{ route('dashboard') }}" class="text-nowrap nav-link">
                        <img src="{{ asset('adm/assets/images/logos/logo(1).png') }}" class="dark-logo" width="180" alt="modernize-img" />
                        <img src="{{ asset('adm/assets/images/logos/logo(1).png') }}" class="light-logo" width="180" alt="modernize-img" />
                    </a>
                </li>
            </ul>

            <div class="d-block d-xl-none">
                <a href="{{ route('dashboard') }}" class="text-nowrap nav-link">
                    <img src="{{ asset('adm/assets/images/logos/logo.png') }}" width="180" alt="modernize-img" />
                </a>
            </div>
            <a class="navbar-toggler nav-icon-hover-bg rounded-circle p-0 mx-0 border-0" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="p-2">
                    <i class="ti ti-dots fs-7"></i>
                </span>
            </a>
            <div
                class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div
                    class="d-flex align-items-center justify-content-between px-0 px-xl-8">
                    <a href="javascript:void(0)" class="nav-link round-40 p-1 ps-0 d-flex d-xl-none align-items-center justify-content-center" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobilenavbar" aria-controls="offcanvasWithBothOptions">
                        <i class="ti ti-align-justified fs-7"></i>
                    </a>
                    <ul
                        class="navbar-nav flex-row ms-auto align-items-center justify-content-center">
                        <!-- ------------------------------- -->
                        <!-- start language Dropdown -->
                        <!-- ------------------------------- -->
                        <li class="nav-item nav-icon-hover-bg rounded-circle">
                            <a class="nav-link moon dark-layout" href="javascript:void(0)">
                                <i class="ti ti-moon moon"></i>
                            </a>
                            <a class="nav-link sun light-layout" href="javascript:void(0)">
                                <i class="ti ti-sun sun"></i>
                            </a>
                        </li>

                        <!-- ------------------------------- -->
                        <!-- end language Dropdown -->
                        <!-- ------------------------------- -->


                        <!-- ------------------------------- -->
                        <!-- start notification Dropdown -->
                        <!-- ------------------------------- -->
                        <li class="nav-item nav-icon-hover-bg rounded-circle dropdown">
                            <a class="nav-link position-relative" href="javascript:void(0)" id="drop1" aria-expanded="false">
                                <i class="ti ti-bell-ringing"></i>
                                @if(auth()->user()->unreadNotifications->isNotEmpty())
                                <div class="notification bg-primary rounded-circle"></div>
                                @endif
                            </a>
                            <div
                                class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop1">
                                <div
                                    class="d-flex align-items-center justify-content-between py-3 px-7">
                                    <h5
                                        class="mb-0 fs-5 fw-semibold">
                                        Notifications
                                    </h5>
                                    <span class="badge text-bg-primary rounded-4 px-3 py-1 lh-sm">{{ auth()->user()->unreadNotifications->count() }} new</span>
                                </div>
                                <div class="message-body" data-simplebar>
                                    @foreach(auth()->user()->unreadNotifications as $notification)

                                    {{-- =============================================== --}}
                                    {{-- 1. NOTIFIKASI BERITA POST (Kunci: 'berita_id') --}}
                                    {{-- =============================================== --}}
                                    @if(isset($notification->data['berita_id']))
                                    <a href="{{ route('liputan.berita', $notification->data['slug']) }}" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            <span class="d-flex align-items-center justify-content-center bg-light-primary rounded-circle" style="width: 48px; height: 48px;">
                                                <i class="ti ti-news text-primary fs-6"></i>
                                            </span>
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? 'Notifikasi Berita Baru' }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ $notification->data['message'] }}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>

                                    {{-- ======================================================== --}}
                                    {{-- 2. NOTIFIKASI UPDATE STATUS PENGADAAN (Kunci: new_status ADA) --}}
                                    {{-- ======================================================== --}}
                                    @elseif(isset($notification->data['pengadaan_hashid']) && isset($notification->data['new_status']))
                                    {{-- Menggunakan route detail pengadaan jika ada, atau URL umum jika tidak --}}
                                    <a href="{{ isset($notification->data['url']) ? $notification->data['url'] : url('getsarpras/pengadaan') }}" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            {{-- Ikon & warna berdasarkan status/tipe yang dikirim dari controller --}}
                                            <span class="d-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background-color: {{ $notification->data['new_status'] == 'Selesai' ? 'rgba(28, 187, 86, 0.1)' : ($notification->data['new_status'] == 'Ditolak' ? 'rgba(239, 68, 68, 0.1)' : 'rgba(102, 117, 255, 0.1)') }};">
                                                <i class="{{ $notification->data['icon_class'] ?? 'ti ti-bell text-info fs-6' }}" style="color: {{ $notification->data['new_status'] == 'Selesai' ? '#1cbb56' : ($notification->data['new_status'] == 'Ditolak' ? '#ef4444' : '#6675ff') }} !important;"></i>
                                            </span>
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? 'Status Pengadaan Diperbarui' }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {!! $notification->data['message'] !!}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>

                                    {{-- ======================================================== --}}
                                    {{-- 3. NOTIFIKASI PERMINTAAN PENGADAAN BARU (Kunci: pengadaan_hashid, tanpa new_status) --}}
                                    {{-- ======================================================== --}}
                                    @elseif(isset($notification->data['pengadaan_hashid']) && !isset($notification->data['new_status']))
                                    {{-- Ini adalah notifikasi pengajuan baru (NewPengadaanRequest) --}}
                                    <a href="{{ isset($notification->data['url']) ? $notification->data['url'] : url('getsarpras/pengadaan') }}" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            {{-- Ikon Pengadaan Baru (Shopping Cart) --}}
                                            <span class="d-flex align-items-center justify-content-center bg-light-info rounded-circle" style="width: 48px; height: 48px;">
                                                <i class="ti ti-shopping-cart text-info fs-6"></i>
                                            </span>
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? 'Permintaan Pengadaan' }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {!! $notification->data['message'] !!}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>

                                    {{-- ======================================================== --}}
                                    {{-- 4. NOTIFIKASI TRANSAKSI PEMUSNAHAN (Kunci: 'pemusnahan_hashid') --}}
                                    {{-- * Termasuk Permintaan Baru dan Konfirmasi * --}}
                                    {{-- ======================================================== --}}
                                    @elseif(isset($notification->data['pemusnahan_hashid']))
                                    {{-- Kita deteksi jika ada kunci 'type' untuk membedakan sukses konfirmasi --}}
                                    @php
                                    $isConfirmed = isset($notification->data['type']) && $notification->data['type'] == 'success_pemusnahan';
                                    $iconClass = $isConfirmed ? 'ti ti-check text-success fs-6' : 'ti ti-trash text-danger fs-6';
                                    $bgColor = $isConfirmed ? 'bg-light-success' : 'bg-light-danger';
                                    @endphp
                                    <a href="{{ isset($notification->data['url']) ? $notification->data['url'] : url('getsarpras/pemusnahan') }}" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            <span class="d-flex align-items-center justify-content-center {{ $bgColor }} rounded-circle" style="width: 48px; height: 48px;">
                                                <i class="{{ $iconClass }}"></i>
                                            </span>
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? ($isConfirmed ? 'Pemusnahan Selesai' : 'Permintaan Pemusnahan') }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {!! $notification->data['message'] !!}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>

                                    {{-- ======================================================== --}}
                                    {{-- 4. NOTIFIKASI PERINGATAN KONDISI ASET (Kunci: 'type' = 'condition_warning') --}}
                                    {{-- ======================================================== --}}
                                    @elseif(isset($notification->data['type']) && $notification->data['type'] == 'condition_warning')
                                    <a href="{{ isset($notification->data['url']) ? $notification->data['url'] : 'javascript:void(0)' }}" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            <span class="d-flex align-items-center justify-content-center bg-light-warning rounded-circle" style="width: 48px; height: 48px;">
                                                <i class="ti ti-alert-triangle text-warning fs-6"></i>
                                            </span>
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? 'Peringatan Aset Rusak' }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {!! $notification->data['message'] !!}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>
                                    {{-- =============================================== --}}
                                    {{-- 5. NOTIFIKASI LAIN/DEFAULT --}}
                                    {{-- =============================================== --}}
                                    @else
                                    {{-- Tampilkan notifikasi yang tidak teridentifikasi --}}
                                    <a href="javascript:void(0)" class="py-6 px-7 d-flex align-items-center dropdown-item notification-item" data-id="{{ $notification->id }}">
                                        <span class="me-3">
                                            {{-- Ikon Default --}}
                                            <img src="{{ asset(optional(App\Models\User::find($notification->data['user_id'] ?? null))->profile_photo) ?? asset('adm/assets/images/profile/user-1.jpg') }}" alt="user" class="rounded-circle" width="48" height="48" />
                                        </span>
                                        <div class="w-100">
                                            <h6 class="mb-1 fw-semibold lh-base">
                                                {{ $notification->data['title'] ?? 'Notifikasi Lain' }}
                                            </h6>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ $notification->data['message'] ?? 'Periksa Log Notifikasi.' }}
                                            </span>
                                            <span class="fs-2 d-block text-body-secondary">
                                                {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </a>
                                    @endif
                                    @endforeach
                                </div>
                                <div class="py-6 px-7 mb-1">
                                    <button class="btn btn-outline-primary w-100 js-mark-all-as-read">
                                        Tandai Semua Sudah Terbaca
                                    </button>
                                </div>
                            </div>
                        </li>
                        @push('scripts')
                        <script>
                            $(document).ready(function() {
                                // Fungsi pembantu untuk mengupdate jumlah notifikasi di UI
                                function updateNotificationCount() {
                                    let currentCount = $('.notification-item').length;
                                    $('.notification-count').text(currentCount + ' new');

                                    if (currentCount > 0) {
                                        $('.notification-dot').show();
                                    } else {
                                        $('.notification-dot').hide();
                                    }
                                }

                                // 1. Logika untuk menandai satu notifikasi sebagai sudah terbaca
                                $('.notification-item').on('click', function(e) {
                                    e.preventDefault();

                                    let notificationId = $(this).data('id');
                                    let itemElement = $(this);
                                    let url = "{{ url('/notification/') }}" + '/' + notificationId + '/read';

                                    $.ajax({
                                        url: url,
                                        type: 'POST',
                                        data: {
                                            _token: "{{ csrf_token() }}"
                                        },
                                        success: function(response) {
                                            if (response.success) {
                                                itemElement.fadeOut(300, function() {
                                                    $(this).remove();
                                                    // Panggil fungsi untuk memperbarui jumlah
                                                    updateNotificationCount();
                                                });
                                            }
                                        },
                                        error: function(xhr, status, error) {
                                            console.error('Ada kesalahan:', error);
                                            alert('Gagal menandai notifikasi sebagai terbaca.');
                                        }
                                    });
                                });

                                // 2. Logika untuk menandai semua notifikasi sebagai sudah terbaca
                                $('.js-mark-all-as-read').on('click', function(e) {
                                    e.preventDefault();

                                    let url = "{{ route('notification.markAllAsRead') }}";
                                    let parentCard = $(this).closest('.dropdown-menu'); // Ganti dengan selector yang benar jika berbeda

                                    $.ajax({
                                        url: url,
                                        type: 'POST',
                                        data: {
                                            _token: "{{ csrf_token() }}"
                                        },
                                        success: function(response) {
                                            if (response.success) {
                                                $('.notification-item').fadeOut(300, function() {
                                                    $(this).remove();
                                                    // Panggil fungsi untuk memperbarui jumlah
                                                    updateNotificationCount();
                                                });
                                                // Jika mau, bisa juga sembunyikan card-nya jika sudah tidak ada notif
                                                // parentCard.find('.message-body').hide();
                                            }
                                        },
                                        error: function(xhr, status, error) {
                                            console.error('Ada kesalahan:', error);
                                            alert('Gagal menandai semua notifikasi sebagai terbaca.');
                                        }
                                    });
                                });
                            });
                        </script>
                        @endpush
                        <!-- ------------------------------- -->
                        <!-- end notification Dropdown -->
                        <!-- ------------------------------- -->

                        <!-- ------------------------------- -->
                        <!-- start profile Dropdown -->
                        <!-- ------------------------------- -->
                        <li class="nav-item dropdown">
                            <a class="nav-link pe-0" href="javascript:void(0)" id="drop1" aria-expanded="false">
                                <div
                                    class="d-flex align-items-center">
                                    <div
                                        class="user-profile-img">
                                        <img src="{{ asset(auth()->user()->profile_photo ?? 'adm/assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="35" height="35" alt="modernize-img" />
                                    </div>
                                </div>
                            </a>
                            <div
                                class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop1">
                                <div
                                    class="profile-dropdown position-relative" data-simplebar>
                                    <div class="py-3 px-7 pb-0">
                                        <h5
                                            class="mb-0 fs-5 fw-semibold">
                                            User Profile
                                        </h5>
                                    </div>
                                    <div
                                        class="d-flex align-items-center py-9 mx-7 border-bottom">
                                        <img src="{{ asset(auth()->user()->profile_photo ?? 'adm/assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="80" height="80" alt="modernize-img" />
                                        <div class="ms-3">
                                            <h5
                                                class="mb-1 fs-3">
                                                {{ auth()->user()->name  }}
                                            </h5>
                                            <span class="mb-1 d-block">{{ auth()->user()->getRoleNames()->first() }}</span>
                                            <p
                                                class="mb-0 d-flex align-items-center gap-2">
                                                <i class="ti ti-mail fs-4"></i>
                                                {{ auth()->user()->email }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="message-body">
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#editProfileModal" class="py-8 px-7 mt-8 d-flex align-items-center">
                                            <span class="d-flex align-items-center justify-content-center text-bg-light rounded-1 p-6">
                                                <img src="{{ asset('adm/assets/images/svgs/icon-account.svg') }}" alt="modernize-img" width="24" height="24" />
                                            </span>
                                            <div
                                                class="w-100 ps-3">
                                                <h6
                                                    class="mb-1 fs-3 fw-semibold lh-base">
                                                    My Profile
                                                </h6>
                                                <span class="fs-2 d-block text-body-secondary">Profile
                                                    Settings</span>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#editCredentialModal" class="py-8 px-7 d-flex align-items-center">
                                            <span class="d-flex align-items-center justify-content-center text-bg-light rounded-1 p-6">
                                                <img src="{{ asset('adm/assets/images/svgs/icon-tasks.svg') }}" alt="modernize-img" width="24" height="24" />
                                            </span>
                                            <div
                                                class="w-100 ps-3">
                                                <h6 class="mb-1 fs-3 fw-semibold lh-base">
                                                    Account
                                                </h6>
                                                <span class="fs-2 d-block text-body-secondary">User & Password</span>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#editAccountModal" class="py-8 px-7 d-flex align-items-center">
                                            <span class="d-flex align-items-center justify-content-center text-bg-light rounded-1 p-6">
                                                <img src="{{ asset('adm/assets/images/svgs/icon-dd-lifebuoy.svg') }}" alt="modernize-img" width="24" height="24" />
                                            </span>
                                            <div
                                                class="w-100 ps-3">
                                                <h6 class="mb-1 fs-3 fw-semibold lh-base">
                                                    Credential
                                                </h6>
                                                <span class="fs-2 d-block text-body-secondary">User & Password</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="d-grid py-4 px-7 pt-8">
                                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-outline-primary">Log Out</a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- ------------------------------- -->
                        <!-- end profile Dropdown -->
                        <!-- ------------------------------- -->
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</header>

<div class="modal fade" id="editProfileModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="scroll-long-outer-modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Profil
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @csrf
                <div class="modal-body">
                    <div class="row">

                        <div class="mb-3 col-6">
                            <label for="phone" class="form-label">Nomor HP</label>
                            <input type="text" name="phone" id="phone" class="form-control">
                        </div>


                        <div class="mb-3 col-6">
                            <label for="birth_date" class="form-label">Tanggal Lahir</label>
                            <input type="date" name="birth_date" id="birth_date" class="form-control">
                        </div>

                        <div class="mb-3 col-6">
                            <label for="gender" class="form-label">Jenis Kelamin</label>
                            <select name="gender" id="gender" class="form-select">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-Laki">Laki-Laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div class="mb-3 col-6">
                            <label for="position" class="form-label">Pekerjaan & Jabatan</label>
                            <input type="text" name="position" id="position" class="form-control">
                        </div>

                        <div class="mb-3 col-6">
                            <label for="bio" class="form-label">Bio</label>
                            <textarea name="bio" id="bio" class="form-control"></textarea>
                        </div>

                        <div class="mb-3 col-6">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea name="address" id="address" class="form-control"></textarea>
                        </div>

                        <div class="mb-3 col-6">
                            <label for="status_pernikahan" class="form-label">Status Pernikahan</label>
                            <select name="status_pernikahan" id="status_pernikahan" class="form-select">
                                <option value="">-- Pilih --</option>
                                <option value="Belum Menikah">Belum Menikah</option>
                                <option value="Menikah">Menikah</option>
                                <option value="Cerai">Cerai</option>
                            </select>
                        </div>

                        <div class="mb-3 col-6">
                            <label for="jumlah_anak" class="form-label">Jumlah Anak</label>
                            <input type="number" name="jumlah_anak" id="jumlah_anak" class="form-control" min="0">
                        </div>

                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn btn-outline-primary  waves-effect text-start" id="btnUpdateProfile">
                    Simpan
                </button>
                <button type="button" class="btn bg-danger-subtle text-danger  waves-effect text-start" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editAccountModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="scroll-long-outer-modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable ">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Account
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @csrf
                <div class="modal-body">
                    <div class="row">

                        <div class="mb-3 col-12">
                            <label for="users_name" class="form-label">Nama </label>
                            <input type="text" name="users_name" id="users_name" value="{{ auth()->user()->name  }}" class="form-control">
                        </div>


                        <div class="mb-3 col-12">
                            <label for="users_email" class="form-label">Email</label>
                            <input type="email" name="users_email" id="users_email" value="{{ auth()->user()->email  }}" class="form-control">
                        </div>

                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn btn-outline-primary  waves-effect text-start" id="btnAccountProfile">
                    Simpan
                </button>
                <button type="button" class="btn bg-danger-subtle text-danger  waves-effect text-start" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editCredentialModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="scroll-long-outer-modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable  ">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Account
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-3 col-12">
                            <label for="old_password" class="form-label">Old Password</label>
                            <input type="password" name="old_password" id="old_password" class="form-control">
                        </div>
                        <div class="mb-3 col-12">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" name="new_password" id="new_password" class="form-control">
                        </div>
                        <div class="mb-3 col-12">
                            <label for="cold_password" class="form-label">Confirm New Password</label>
                            <input type="password" name="cold_password" id="cold_password" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn btn-outline-primary  waves-effect text-start" id="btnCredentialProfile">
                    Simpan
                </button>
                <button type="button" class="btn bg-danger-subtle text-danger  waves-effect text-start" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
    $(document).ready(function() {

        $('#editAccountModal').on('show.bs.modal', function() {
            $.ajax({
                url: '{{ route("profiles.index") }}',
                method: 'GET',
                success: function(res) {
                    const p = res.data;

                    $('#phone').val(p?.phone ?? '');
                    $('#address').val(p?.address ?? '');
                    $('#birth_date').val(p?.birth_date ?? '');
                    $('#gender').val(p?.gender ?? '');
                    $('#position').val(p?.position ?? '');
                    $('#bio').val(p?.bio ?? '');
                    $('#status_pernikahan').val(p?.status_pernikahan ?? '');
                    $('#jumlah_anak').val(p?.jumlah_anak ?? 0);
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memuat Data',
                        text: 'Gagal mengambil data profil. Coba lagi nanti.',
                    });
                }
            });
        });

        $('#btnAccountProfile').on('click', function() {
            let data = {
                name: $('#users_name').val(),
                email: $('#users_email').val(),
                _token: $('meta[name="csrf-token"]').attr('content')
            };

            $.ajax({
                url: "{{ route('account.update') }}",
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload(); // ✅ RELOAD halaman setelah alert sukses
                    });

                    $('#editAccountModal').modal('hide');

                    // Opsional: perbarui tampilan nama/email di UI
                    // $('#sidebar-name').text(response.user.name);
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON?.errors;
                    let errorMessage = 'Terjadi kesalahan.';

                    if (errors) {
                        errorMessage = Object.values(errors).map(e => e.join('<br>')).join('<br>');
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        html: errorMessage
                    });
                }
            });
        });

        $('#editProfileModal').on('show.bs.modal', function() {
            $.ajax({
                url: '{{ route("profiles.index") }}',
                method: 'GET',
                success: function(res) {
                    const p = res.data;

                    $('#phone').val(p?.phone ?? '');
                    $('#address').val(p?.address ?? '');
                    $('#birth_date').val(p?.birth_date ?? '');
                    $('#gender').val(p?.gender ?? '');
                    $('#position').val(p?.position ?? '');
                    $('#bio').val(p?.bio ?? '');
                    $('#status_pernikahan').val(p?.status_pernikahan ?? '');
                    $('#jumlah_anak').val(p?.jumlah_anak ?? 0);
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memuat Data',
                        text: 'Gagal mengambil data profil. Coba lagi nanti.',
                    });
                }
            });
        });

        $('#btnUpdateProfile').on('click', function() {
            let data = {
                phone: $('#phone').val(),
                birth_date: $('#birth_date').val(),
                gender: $('#gender').val(),
                position: $('#position').val(),
                bio: $('#bio').val(),
                address: $('#address').val(),
                status_pernikahan: $('#status_pernikahan').val(),
                jumlah_anak: $('#jumlah_anak').val(),
                _token: $('meta[name="csrf-token"]').attr('content'),
            };

            $.ajax({
                url: "{{ route('profiles.store') }}",
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Profil berhasil diperbarui.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    $('#editProfileModal').modal('hide');
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON?.errors;
                    let errorMessage = 'Terjadi kesalahan.';

                    if (errors) {
                        errorMessage = Object.values(errors).map(e => e.join('<br>')).join('<br>');
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        html: errorMessage
                    });
                }
            });
        });

        $('#btnCredentialProfile').on('click', function() {
            let data = {
                phone: $('#phone').val(),
                birth_date: $('#birth_date').val(),
                gender: $('#gender').val(),
                position: $('#position').val(),
                bio: $('#bio').val(),
                address: $('#address').val(),
                status_pernikahan: $('#status_pernikahan').val(),
                jumlah_anak: $('#jumlah_anak').val(),
                _token: $('meta[name="csrf-token"]').attr('content'),
            };

            $.ajax({
                url: "{{ route('profiles.store') }}",
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Profil berhasil diperbarui.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    $('#editProfileModal').modal('hide');
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON?.errors;
                    let errorMessage = 'Terjadi kesalahan.';

                    if (errors) {
                        errorMessage = Object.values(errors).map(e => e.join('<br>')).join('<br>');
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        html: errorMessage
                    });
                }
            });
        });

    });
</script>
@endpush