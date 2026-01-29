<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="horizontal">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'Login' }}</title>
    <link rel="shortcut icon" href="{{ asset('adm/assets/images/logos/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('adm/assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('adm/assets/libs/sweetalert2/dist/sweetalert2.min.css') }}">
    @stack('styles')
</head>

<body>
    <div id="main-wrapper" class="auth-customizer-none">
        @yield('content')
    </div>

    <script src="{{ asset('adm/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adm/assets/libs/simplebar/dist/simplebar.min.js') }}"></script>
    <script src="{{ asset('adm/assets/js/theme/app.horizontal.init.js') }}"></script>
    <script src="{{ asset('adm/assets/js/theme/theme.js') }}"></script>
    <script src="{{ asset('adm/assets/js/theme/app.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
    <script src="{{ asset('adm/assets/libs/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    @stack('scripts')
</body>

</html>