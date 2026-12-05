<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/png" href="https://cwcu.ac.id/theme/assets/img/logo2.png" />

    <!-- Core Css -->
    <link rel="stylesheet" href="{{ asset('dist/assets/css/styles.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist/assets/libs/sweetalert2/dist/sweetalert2.min.css') }}" />



    <link rel="stylesheet" href="{{ asset('dist/assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - (IAM) Identity & Access Management </title>

    <script>
        // Konfigurasi default & Pengambilan data dari LocalStorage
        const themeConfig = {
            theme: localStorage.getItem("user-theme") || "Blue_Theme",
            mode: localStorage.getItem("user-layout-mode") || "light",
            dir: localStorage.getItem("user-direction") || "ltr",
            layout: localStorage.getItem("user-layout-type") || "vertical",
            container: localStorage.getItem("user-container") || "boxed",
            sidebar: localStorage.getItem("user-sidebar-type") || "full",
            cardBorder: localStorage.getItem("user-card-border") || "false"
        };


        // Terapkan langsung ke elemen root (HTML)
        document.documentElement.setAttribute("data-color-theme", themeConfig.theme);
        document.documentElement.setAttribute("data-bs-theme", themeConfig.mode);
        document.documentElement.setAttribute("dir", themeConfig.dir);
        document.documentElement.setAttribute("data-layout", themeConfig.layout);
        document.documentElement.setAttribute("data-boxed-layout", themeConfig.container);
        document.documentElement.setAttribute("data-sidebartype", themeConfig.sidebar);
        document.documentElement.setAttribute("data-card-with-border", themeConfig.cardBorder);
    </script>
    <style>
        /* Sidebar Search & Active Category Navigation */
        .sidebar-search-wrapper {
            padding: 10px 20px 8px;
        }
        .sidebar-search-box {
            position: relative;
            display: flex;
            align-items: center;
        }
        .sidebar-search-box .sidebar-search-icon {
            position: absolute;
            left: 11px;
            color: var(--bs-secondary-color);
            font-size: 16px;
            pointer-events: none;
        }
        .sidebar-search-box .form-control {
            padding-left: 34px;
            padding-right: 30px;
            font-size: 13px;
            border-radius: 8px;
            border-color: var(--bs-border-color);
            background-color: var(--bs-tertiary-bg);
            height: 36px;
        }
        .sidebar-search-box .form-control:focus {
            background-color: var(--bs-body-bg);
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 0.15rem rgba(var(--bs-primary-rgb), 0.15);
        }
        .sidebar-search-clear {
            position: absolute;
            right: 8px;
            border: 0;
            background: transparent;
            color: var(--bs-secondary-color);
            padding: 2px 4px;
            line-height: 1;
            cursor: pointer;
            display: none;
        }
        .sidebar-search-clear:hover {
            color: var(--bs-danger);
        }
        .left-sidebar.with-vertical .scroll-sidebar {
            height: calc(100vh - 228px);
        }
        .sidebar-category-toggle {
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 8px !important;
            margin-top: 14px !important;
            border-radius: 6px;
            user-select: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .sidebar-category-toggle:hover {
            background-color: var(--bs-tertiary-bg);
        }
        .sidebar-category-toggle.is-active-category {
            color: var(--bs-primary);
        }
        .sidebar-category-toggle .category-chevron {
            font-size: 14px;
            transition: transform 0.2s ease;
        }
        .sidebar-category-toggle[aria-expanded="false"] .category-chevron {
            transform: rotate(-90deg);
        }
        .sidebar-item.is-collapsed-item,
        .sidebar-item.is-search-hidden,
        .sidebar-category-toggle.is-search-hidden {
            display: none !important;
        }
        .sidebar-search-empty {
            display: none;
            padding: 24px 12px;
            text-align: center;
            color: var(--bs-secondary-color);
        }
        @media (min-width: 1300px) {
            [data-layout="vertical"] [data-sidebartype="mini-sidebar"] .left-sidebar:not(:hover) .sidebar-search-wrapper,
            [data-layout="vertical"] [data-sidebartype="mini-sidebar"] .left-sidebar:not(:hover) .category-meta {
                display: none !important;
            }
        }
    </style>
    @stack('styles')
</head>