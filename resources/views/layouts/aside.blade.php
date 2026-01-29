<aside class="left-sidebar with-vertical">
    <div>
        <!-- ---------------------------------- -->
        <!-- Start Vertical Layout Sidebar -->
        <!-- ---------------------------------- -->
        <div
            class="brand-logo d-flex align-items-center justify-content-between">
            <a
                href="{{ route('dashboard') }}"
                class="text-nowrap logo-img">
                <img
                    src="{{ asset('adm/assets/images/logos/logo(1).png') }}"
                    class="dark-logo"
                    alt="Logo-Dark" />
                <img
                    src="{{ asset('adm/assets/images/logos/logo(1).png') }}"
                    class="light-logo"
                    alt="Logo-light" />
            </a>
            <a
                href="javascript:void(0)"
                class="sidebartoggler ms-auto text-decoration-none fs-5 d-block d-xl-none">
                <i class="ti ti-x"></i>
            </a>
        </div>

        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
            <ul id="sidebarnav">
                <!-- Home -->
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Home</span>
                </li>

                <!-- Dashboard -->
                <li class="sidebar-item">
                    <a class="sidebar-link " href="{{ route('dashboard') }}" aria-expanded="false">
                        <span> <i class="ti ti-home-2"></i> </span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>


                @include('layouts.menus')


            </ul>
        </nav>

        <div
            class="fixed-profile p-3 mx-4 mb-2 bg-secondary-subtle rounded mt-3">
            <div class="hstack gap-3">
                <div class="john-img">
                    <img
                        src="{{ asset(auth()->user()->profile_photo ?? 'adm/assets/images/profile/user-1.jpg') }}"
                        class="rounded-circle"
                        width="40"
                        height="40"
                        alt="modernize-img" />
                </div>
                <div class="john-title">
                    <h6 class="mb-0 fs-4 fw-semibold">{{ auth()->user()->name  }}</h6>
                    <span class="fs-2">{{ auth()->user()->getRoleNames()->first() }}</span>
                </div>
                <button
                    class="border-0 bg-transparent text-primary ms-auto"
                    tabindex="0"
                    type="button"
                    aria-label="logout"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    data-bs-title="logout">
                    <i class="ti ti-power fs-6"></i>
                </button>
            </div>
        </div>

        <!-- ---------------------------------- -->
        <!-- Start Vertical Layout Sidebar -->
        <!-- ---------------------------------- -->
    </div>
</aside>