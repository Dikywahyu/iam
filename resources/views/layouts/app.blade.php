<!DOCTYPE html>
<html lang="en"
    dir="ltr"
    data-bs-theme="light"
    data-color-theme="Blue_Theme"
    data-layout="horizontal">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Favicon icon-->
    <link
        rel="shortcut icon"
        type="image/png"
        href="{{ asset('adm/assets/images/logos/logo.png') }}" />

    <!-- Core Css -->
    <link rel="stylesheet" href="{{ asset('adm/assets/css/styles.css') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboar' }}</title>
    <link rel="stylesheet" href="{{ asset('adm/assets/libs/owl.carousel/dist/assets/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adm/assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adm/assets/libs/sweetalert2/dist/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adm/assets/libs/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css">
    <style>
        /* Gaya Kustom untuk Kontrol Responsif DataTables */
        table.dataTable.dtr-inline.collapsed>tbody>tr>td.dtr-control:before,
        table.dataTable.dtr-inline.collapsed>tbody>tr>th.dtr-control:before {
            top: 50%;
            left: -15px;
            height: 1em;
            width: 1em;
            margin-top: -9px;
            display: block;
            position: absolute;
            color: white;
            border: .15em solid white;
            border-radius: 1em;
            box-shadow: 0 0 .2em #444;
            box-sizing: content-box;
            text-align: center;
            text-indent: 0 !important;
            font-family: "Courier New", Courier, monospace;
            line-height: 1em;
            content: "+";
            background-color: #0d6efd;
        }

        /* Gaya untuk ikon saat baris DIBUKA (child row ditampilkan) */
        /* Anda mungkin juga ingin menyesuaikan gaya untuk ikon '-' */
        table.dataTable.dtr-inline.collapsed>tbody>tr.parent>td.dtr-control:before,
        table.dataTable.dtr-inline.collapsed>tbody>tr.parent>th.dtr-control:before {
            content: "-";
            background-color: #dc3545;
            /* Contoh warna merah untuk ikon "-" */
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Preloader -->
    @include('layouts.preloader')
    <div id="main-wrapper">
        <!-- Sidebar Start -->
        @include('layouts.aside')

        <!--  Sidebar End -->
        <div class="page-wrapper">
            <!--  Header Start -->
            @include('layouts.header')
            <!--  Header End -->

            @include('layouts.aside2')

            <div class="body-wrapper">
                @yield('content')
            </div>


            <script>
                // Fungsi untuk menangani perubahan tema warna dan menyimpannya di localStorage
                function handleColorTheme(themeName) {
                    document.documentElement.setAttribute("data-color-theme", themeName);
                    localStorage.setItem("themeColor", themeName);
                    updateCheckmark(themeName);
                }

                // Fungsi untuk menangani perubahan tema terang/gelap dan menyimpannya di localStorage
                function handleThemeLayout(themeLayout) {
                    document.documentElement.setAttribute("data-bs-theme", themeLayout);
                    localStorage.setItem("themeLayout", themeLayout);
                }

                // Fungsi untuk menangani perubahan arah tema (LTR/RTL) dan menyimpannya di localStorage
                function handleThemeDirection(themeDirection) {
                    document.documentElement.setAttribute("dir", themeDirection);
                    localStorage.setItem("themeDirection", themeDirection);
                }

                // Fungsi untuk menangani perubahan tipe layout dan menyimpannya di localStorage
                function handlePageLayout(pageLayout) {
                    document.documentElement.setAttribute("data-layout", pageLayout);
                    localStorage.setItem("pageLayout", pageLayout);
                }

                // Fungsi untuk memperbarui tanda centang pada radio button tema warna
                function updateCheckmark(themeName) {
                    const colorBoxes = document.querySelectorAll('.color-box i');
                    colorBoxes.forEach(box => {
                        box.style.display = 'none';
                    });

                    const selectedBox = document.querySelector(`#${themeName} + label .color-box i`);
                    if (selectedBox) {
                        selectedBox.style.display = 'flex';
                    }
                }

                document.addEventListener("DOMContentLoaded", function() {
                    // Memuat tema dari localStorage saat halaman dimuat
                    const savedColorTheme = localStorage.getItem("themeColor");
                    const savedThemeLayout = localStorage.getItem("themeLayout");
                    const savedThemeDirection = localStorage.getItem("themeDirection");
                    const savedPageLayout = localStorage.getItem("pageLayout");


                    // Terapkan tema warna jika ada
                    if (savedColorTheme) {
                        document.documentElement.setAttribute("data-color-theme", savedColorTheme);

                        // Temukan radio button yang sesuai dengan tema yang tersimpan dan centang
                        const radioInput = document.getElementById(savedColorTheme);
                        if (radioInput) {
                            radioInput.checked = true;
                        }
                        updateCheckmark(savedColorTheme);
                    }

                    // Terapkan tema terang/gelap jika ada
                    if (savedThemeLayout) {
                        document.documentElement.setAttribute("data-bs-theme", savedThemeLayout);
                        const radioInput = document.getElementById(savedThemeLayout + '-layout');
                        if (radioInput) {
                            radioInput.checked = true;
                        }
                    }

                    // Terapkan arah tema jika ada
                    if (savedThemeDirection) {
                        document.documentElement.setAttribute("dir", savedThemeDirection);
                        const radioInput = document.getElementById(savedThemeDirection + '-layout');
                        if (radioInput) {
                            radioInput.checked = true;
                        }
                    }

                    // Terapkan tipe layout jika ada
                    if (savedPageLayout) {
                        document.documentElement.setAttribute("data-layout", savedPageLayout);
                        const radioInput = document.getElementById(savedPageLayout + '-layout');
                        if (radioInput) {
                            radioInput.checked = true;
                        }
                    }

                    // Tambahkan event listener untuk tema terang/gelap
                    const themeRadios = document.querySelectorAll('input[name="theme-layout"]');
                    themeRadios.forEach(radio => {
                        radio.addEventListener("change", function() {
                            handleThemeLayout(this.id.split('-')[0]);
                        });
                    });

                    // Tambahkan event listener untuk arah tema
                    const directionRadios = document.querySelectorAll('input[name="direction-l"]');
                    directionRadios.forEach(radio => {
                        radio.addEventListener("change", function() {
                            handleThemeDirection(this.id.split('-')[0]);
                        });
                    });

                    // Tambahkan event listener untuk tipe layout
                    const pageLayoutRadios = document.querySelectorAll('input[name="page-layout"]');
                    pageLayoutRadios.forEach(radio => {
                        radio.addEventListener("change", function() {
                            handlePageLayout(this.id.split('-')[0]);
                        });
                    });

                    // Inisialisasi tooltip Bootstrap
                    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                    tooltipTriggerList.map(function(tooltipTriggerEl) {
                        return new bootstrap.Tooltip(tooltipTriggerEl);
                    });

                });
            </script>
            <button
                class="btn btn-primary p-3 rounded-circle d-flex align-items-center justify-content-center customizer-btn"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasExample"
                aria-controls="offcanvasExample">
                <i class="icon ti ti-settings fs-7"></i>
            </button>

            <div
                class="offcanvas customizer offcanvas-end"
                tabindex="-1"
                id="offcanvasExample"
                aria-labelledby="offcanvasExampleLabel">
                <div
                    class="d-flex align-items-center justify-content-between p-3 border-bottom">
                    <h4
                        class="offcanvas-title fw-semibold"
                        id="offcanvasExampleLabel">
                        Settings
                    </h4>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body h-n80" data-simplebar>
                    <h6 class="fw-semibold fs-4 mb-2">Theme</h6>

                    <div
                        class="d-flex flex-row gap-3 customizer-box"
                        role="group">
                        <input
                            type="radio"
                            class="btn-check light-layout"
                            name="theme-layout"
                            id="light-layout"
                            autocomplete="off" />
                        <label
                            class="btn p-9 btn-outline-primary rounded-2"
                            for="light-layout">
                            <i
                                class="icon ti ti-brightness-up fs-7 me-2"></i>Light
                        </label>

                        <input
                            type="radio"
                            class="btn-check dark-layout"
                            name="theme-layout"
                            id="dark-layout"
                            autocomplete="off" />
                        <label
                            class="btn p-9 btn-outline-primary rounded-2"
                            for="dark-layout">
                            <i class="icon ti ti-moon fs-7 me-2"></i>Dark
                        </label>
                    </div>

                    <h6 class="mt-5 fw-semibold fs-4 mb-2">
                        Theme Direction
                    </h6>
                    <div
                        class="d-flex flex-row gap-3 customizer-box"
                        role="group">
                        <input
                            type="radio"
                            class="btn-check"
                            name="direction-l"
                            id="ltr-layout"
                            autocomplete="off" />
                        <label
                            class="btn p-9 btn-outline-primary"
                            for="ltr-layout">
                            <i
                                class="icon ti ti-text-direction-ltr fs-7 me-2"></i>LTR
                        </label>

                        <input
                            type="radio"
                            class="btn-check"
                            name="direction-l"
                            id="rtl-layout"
                            autocomplete="off" />
                        <label
                            class="btn p-9 btn-outline-primary"
                            for="rtl-layout">
                            <i
                                class="icon ti ti-text-direction-rtl fs-7 me-2"></i>RTL
                        </label>
                    </div>

                    <h6 class="mt-5 fw-semibold fs-4 mb-2">Theme Colors</h6>

                    <div class="d-flex flex-row flex-wrap gap-3 customizer-box color-pallete" role="group">
                        <input type="radio" class="btn-check" name="color-theme-layout" id="Blue_Theme" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Blue_Theme')" for="Blue_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="BLUE_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-1">
                            </div>
                        </label>

                        <input type="radio" class="btn-check" name="color-theme-layout" id="Aqua_Theme" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Aqua_Theme')" for="Aqua_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="AQUA_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-2">
                                <i class="ti ti-check text-white d-flex icon fs-5"></i>
                            </div>
                        </label>

                        <input type="radio" class="btn-check" name="color-theme-layout" id="Purple_Theme" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Purple_Theme')" for="Purple_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="PURPLE_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-3">
                            </div>
                        </label>

                        <input type="radio" class="btn-check" name="color-theme-layout" id="green-theme-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Green_Theme')" for="green-theme-layout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="GREEN_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-4">
                            </div>
                        </label>

                        <input type="radio" class="btn-check" name="color-theme-layout" id="cyan-theme-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Cyan_Theme')" for="cyan-theme-layout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="CYAN_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-5">
                            </div>
                        </label>

                        <input type="radio" class="btn-check" name="color-theme-layout" id="orange-theme-layout" autocomplete="off" />
                        <label class="btn p-9 btn-outline-primary d-flex align-items-center justify-content-center" onclick="handleColorTheme('Orange_Theme')" for="orange-theme-layout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="ORANGE_THEME">
                            <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-6">
                            </div>
                        </label>
                    </div>

                    <h6 class="mt-5 fw-semibold fs-4 mb-2">Layout Type</h6>
                    <div
                        class="d-flex flex-row gap-3 customizer-box"
                        role="group">
                        <div>
                            <input
                                type="radio"
                                class="btn-check"
                                name="page-layout"
                                id="vertical-layout"
                                autocomplete="off" />
                            <label
                                class="btn p-9 btn-outline-primary"
                                for="vertical-layout">
                                <i
                                    class="icon ti ti-layout-sidebar-right fs-7 me-2"></i>Vertical
                            </label>
                        </div>
                        <div>
                            <input
                                type="radio"
                                class="btn-check"
                                name="page-layout"
                                id="horizontal-layout"
                                autocomplete="off" />
                            <label
                                class="btn p-9 btn-outline-primary"
                                for="horizontal-layout">
                                <i
                                    class="icon ti ti-layout-navbar fs-7 me-2"></i>Horizontal
                            </label>
                        </div>
                    </div>

                    <h6 class="mt-5 fw-semibold fs-4 mb-2">
                        Container Option
                    </h6>

                    <div
                        class="d-flex flex-row gap-3 customizer-box"
                        role="group">
                        <input
                            type="radio"
                            class="btn-check"
                            name="layout"
                            id="boxed-layout"
                            autocomplete="off" />
                        <label
                            class="btn p-9 btn-outline-primary"
                            for="boxed-layout">
                            <i
                                class="icon ti ti-layout-distribute-vertical fs-7 me-2"></i>Boxed
                        </label>

                        <input
                            type="radio"
                            class="btn-check"
                            name="layout"
                            id="full-layout"
                            autocomplete="off" />
                        <label
                            class="btn p-9 btn-outline-primary"
                            for="full-layout">
                            <i
                                class="icon ti ti-layout-distribute-horizontal fs-7 me-2"></i>Full
                        </label>
                    </div>

                    <h6 class="fw-semibold fs-4 mb-2 mt-5">Sidebar Type</h6>
                    <div
                        class="d-flex flex-row gap-3 customizer-box"
                        role="group">
                        <a href="javascript:void(0)" class="fullsidebar">
                            <input
                                type="radio"
                                class="btn-check"
                                name="sidebar-type"
                                id="full-sidebar"
                                autocomplete="off" />
                            <label
                                class="btn p-9 btn-outline-primary"
                                for="full-sidebar">
                                <i
                                    class="icon ti ti-layout-sidebar-right fs-7 me-2"></i>Full
                            </label>
                        </a>
                        <div>
                            <input
                                type="radio"
                                class="btn-check"
                                name="sidebar-type"
                                id="mini-sidebar"
                                autocomplete="off" />
                            <label
                                class="btn p-9 btn-outline-primary"
                                for="mini-sidebar">
                                <i
                                    class="icon ti ti-layout-sidebar fs-7 me-2"></i>Collapse
                            </label>
                        </div>
                    </div>

                    <h6 class="mt-5 fw-semibold fs-4 mb-2">Card With</h6>

                    <div
                        class="d-flex flex-row gap-3 customizer-box"
                        role="group">
                        <input
                            type="radio"
                            class="btn-check"
                            name="card-layout"
                            id="card-with-border"
                            autocomplete="off" />
                        <label
                            class="btn p-9 btn-outline-primary"
                            for="card-with-border">
                            <i class="icon ti ti-border-outer fs-7 me-2"></i>Border
                        </label>

                        <input
                            type="radio"
                            class="btn-check"
                            name="card-layout"
                            id="card-without-border"
                            autocomplete="off" />
                        <label
                            class="btn p-9 btn-outline-primary"
                            for="card-without-border">
                            <i class="icon ti ti-border-none fs-7 me-2"></i>Shadow
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!--  Search Bar -->
        <div
            class="modal fade"
            id="exampleModal"
            tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content rounded-1">
                    <div class="modal-header border-bottom">
                        <input
                            type="search"
                            class="form-control fs-3"
                            placeholder="Search here"
                            id="search" />
                        <a
                            href="javascript:void(0)"
                            data-bs-dismiss="modal"
                            class="lh-1">
                            <i class="ti ti-x fs-5 ms-3"></i>
                        </a>
                    </div>
                    <div class="modal-body message-body" data-simplebar="">
                        <h5 class="mb-0 fs-5 p-1">Quick Page Links</h5>
                        <ul class="list mb-0 py-2">
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Modern</span>
                                    <span class="text-muted d-block">/dashboards/dashboard1</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Dashboard</span>
                                    <span class="text-muted d-block">/dashboards/dashboard2</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Contacts</span>
                                    <span class="text-muted d-block">/apps/contacts</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Posts</span>
                                    <span class="text-muted d-block">/apps/blog/posts</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Detail</span>
                                    <span class="text-muted d-block">/apps/blog/detail/streaming-video-way-before-it-was-cool-go-dark-tomorrow</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Shop</span>
                                    <span class="text-muted d-block">/apps/ecommerce/shop</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Modern</span>
                                    <span class="text-muted d-block">/dashboards/dashboard1</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Dashboard</span>
                                    <span class="text-muted d-block">/dashboards/dashboard2</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Contacts</span>
                                    <span class="text-muted d-block">/apps/contacts</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Posts</span>
                                    <span class="text-muted d-block">/apps/blog/posts</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Detail</span>
                                    <span class="text-muted d-block">/apps/blog/detail/streaming-video-way-before-it-was-cool-go-dark-tomorrow</span>
                                </a>
                            </li>
                            <li class="p-1 mb-1 bg-hover-light-black">
                                <a href="javascript:void(0)">
                                    <span class="d-block">Shop</span>
                                    <span class="text-muted d-block">/apps/ecommerce/shop</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!--  Shopping Cart -->
        <div
            class="offcanvas offcanvas-end shopping-cart"
            tabindex="-1"
            id="offcanvasRight"
            aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header justify-content-between py-4">
                <h5
                    class="offcanvas-title fs-5 fw-semibold"
                    id="offcanvasRightLabel">
                    Shopping Cart
                </h5>
                <span class="badge bg-primary rounded-4 px-3 py-1 lh-sm">5 new</span>
            </div>
            <div class="offcanvas-body h-100 px-4 pt-0" data-simplebar>
                <ul class="mb-0">
                    <li class="pb-7">
                        <div class="d-flex align-items-center">
                            <img
                                src="{{ asset('adm/assets/images/products/product-1.jpg') }}"
                                width="95"
                                height="75"
                                class="rounded-1 me-9 flex-shrink-0"
                                alt="modernize-img" />
                            <div>
                                <h6 class="mb-1">Supreme toys cooker</h6>
                                <p class="mb-0 text-muted fs-2">
                                    Kitchenware Item
                                </p>
                                <div
                                    class="d-flex align-items-center justify-content-between mt-2">
                                    <h6
                                        class="fs-2 fw-semibold mb-0 text-muted">
                                        $250
                                    </h6>
                                    <div
                                        class="input-group input-group-sm w-50">
                                        <button
                                            class="btn border-0 round-20 minus p-0 bg-success-subtle text-success"
                                            type="button"
                                            id="add1">
                                            -
                                        </button>
                                        <input
                                            type="text"
                                            class="form-control round-20 bg-transparent text-muted fs-2 border-0 text-center qty"
                                            placeholder=""
                                            aria-label="Example text with button addon"
                                            aria-describedby="add1"
                                            value="1" />
                                        <button
                                            class="btn text-success bg-success-subtle p-0 round-20 border-0 add"
                                            type="button"
                                            id="addo2">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="pb-7">
                        <div class="d-flex align-items-center">
                            <img
                                src="{{ asset('adm/assets/images/products/product-2.jpg') }}"
                                width="95"
                                height="75"
                                class="rounded-1 me-9 flex-shrink-0"
                                alt="modernize-img" />
                            <div>
                                <h6 class="mb-1">Supreme toys cooker</h6>
                                <p class="mb-0 text-muted fs-2">
                                    Kitchenware Item
                                </p>
                                <div
                                    class="d-flex align-items-center justify-content-between mt-2">
                                    <h6
                                        class="fs-2 fw-semibold mb-0 text-muted">
                                        $250
                                    </h6>
                                    <div
                                        class="input-group input-group-sm w-50">
                                        <button
                                            class="btn border-0 round-20 minus p-0 bg-success-subtle text-success"
                                            type="button"
                                            id="add2">
                                            -
                                        </button>
                                        <input
                                            type="text"
                                            class="form-control round-20 bg-transparent text-muted fs-2 border-0 text-center qty"
                                            placeholder=""
                                            aria-label="Example text with button addon"
                                            aria-describedby="add2"
                                            value="1" />
                                        <button
                                            class="btn text-success bg-success-subtle p-0 round-20 border-0 add"
                                            type="button"
                                            id="addon34">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="pb-7">
                        <div class="d-flex align-items-center">
                            <img
                                src="{{ asset('adm/assets/images/products/product-3.jpg') }}"
                                width="95"
                                height="75"
                                class="rounded-1 me-9 flex-shrink-0"
                                alt="modernize-img" />
                            <div>
                                <h6 class="mb-1">Supreme toys cooker</h6>
                                <p class="mb-0 text-muted fs-2">
                                    Kitchenware Item
                                </p>
                                <div
                                    class="d-flex align-items-center justify-content-between mt-2">
                                    <h6
                                        class="fs-2 fw-semibold mb-0 text-muted">
                                        $250
                                    </h6>
                                    <div
                                        class="input-group input-group-sm w-50">
                                        <button
                                            class="btn border-0 round-20 minus p-0 bg-success-subtle text-success"
                                            type="button"
                                            id="add3">
                                            -
                                        </button>
                                        <input
                                            type="text"
                                            class="form-control round-20 bg-transparent text-muted fs-2 border-0 text-center qty"
                                            placeholder=""
                                            aria-label="Example text with button addon"
                                            aria-describedby="add3"
                                            value="1" />
                                        <button
                                            class="btn text-success bg-success-subtle p-0 round-20 border-0 add"
                                            type="button"
                                            id="addon3">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
                <div class="align-bottom">
                    <div class="d-flex align-items-center pb-7">
                        <span class="text-dark fs-3">Sub Total</span>
                        <div class="ms-auto">
                            <span class="text-dark fw-semibold fs-3">$2530</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center pb-7">
                        <span class="text-dark fs-3">Total</span>
                        <div class="ms-auto">
                            <span class="text-dark fw-semibold fs-3">$6830</span>
                        </div>
                    </div>
                    <a
                        href="../horizontal/eco-checkout.html"
                        class="btn btn-outline-primary w-100">Go to shopping cart</a>
                </div>
            </div>
        </div>
    </div>
    <div class="dark-transparent sidebartoggler"></div>
    <script src="{{ asset('adm/assets/js/vendor.min.js') }}"></script>
    <!-- Import Js Files -->
    <script src="{{ asset('adm/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adm/assets/libs/simplebar/dist/simplebar.min.js') }}"></script>
    <script src="{{ asset('adm/assets/js/theme/app.horizontal.init.js') }}"></script>
    <script src="{{ asset('adm/assets/js/theme/theme.js') }}"></script>
    <script src="{{ asset('adm/assets/js/theme/app.min.js') }}"></script>
    <script src="{{ asset('adm/assets/js/theme/sidebarmenu.js') }}"></script>

    <!-- solar icons -->
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
    <script src="{{ asset('adm/assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <!-- <script src="{{ asset('adm/assets/js/dashboards/dashboard2.js') }}"></script> -->

    <script src="{{ asset('adm/assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>

    <script src="{{ asset('adm/assets/js/datatable/datatable-advanced.init.js') }}"></script>
    <script src="{{ asset('adm/assets/libs/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('adm/assets/js/forms/sweet-alert.init.js') }}"></script>
    <script src="{{ asset('adm/assets/libs/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('adm/assets/libs/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('adm/assets/js/forms/select2.init.js') }}"></script>
    <script src="{{ asset('adm/assets/libs/owl.carousel/dist/owl.carousel.min.js') }}"></script>
    @stack('scripts')
</body>

</html>