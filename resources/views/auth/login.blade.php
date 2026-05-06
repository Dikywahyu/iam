@extends('layouts.auth')

@section('content')
<div class="position-relative overflow-hidden radial-gradient min-vh-100 w-100">
    <div class="position-relative z-index-5">
        <div class="row">
            <div class="col-xl-7 col-xxl-8">
                <a href="#" class="text-nowrap logo-img d-block px-4 py-9 w-100">
                    <img src="{{ asset('adm/assets/images/logos/logo(1).png') }}" class="dark-logo" alt="Logo-Dark" />
                    <img src="{{ asset('adm/assets/images/logos/logo(1).png') }}" class="light-logo" alt="Logo-light" />
                </a>
                <div class="d-none d-xl-flex align-items-center justify-content-center h-n80">
                    <img src="{{ asset('adm/assets/images/backgrounds/login-security.svg') }}" alt="login" class="img-fluid" width="500">
                </div>
            </div>

            <div class="col-xl-5 col-xxl-4">
                <div class="authentication-login min-vh-100 bg-body row justify-content-center align-items-center p-4">
                    <div class="auth-max-width col-sm-8 col-md-6 col-xl-7 px-4">
                        <div class="align-items-center justify-content-center text-center">
                            <h2 class="mb-1 fs-7 fw-bolder">Welcome to CWCU</h2>
                            <p class="mb-7">Your Dashboard</p>
                        </div>

                        <div class="alert alert-info border-0 shadow-none mb-7" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-info-circle fs-6 me-2"></i>
                                <span class="fs-3">Silakan gunakan akun <strong>Google</strong> Anda untuk akses lebih cepat dan aman.</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-2 mb-sm-0">
                                <a class="btn text-dark border border-primary fw-semibold d-flex align-items-center justify-content-center rounded-2 py-8 shadow-sm"
                                    href="{{ route('login.google') }}" role="button">
                                    <img src="{{ asset('adm/assets/images/svgs/google-icon.svg') }} " alt="modernize-img" class="img-fluid me-2" width="18" height="18">
                                    <span class="flex-shrink-0">Sign In with Google</span>
                                </a>
                            </div>
                        </div>

                        <div class="position-relative text-center my-4">
                            <p class="mb-0 fs-2 px-3 d-inline-block bg-body text-muted z-index-5 position-relative">atau</p>
                            <span class="border-top w-100 position-absolute top-50 start-50 translate-middle" style="opacity: 0.5;"></span>
                        </div>

                        <div id="loginControl" class="animate__animated animate__fadeIn">
                            <div class="row">
                                <div class="col-12 mb-2 mb-sm-0 text-center">
                                    <a class="text-muted fs-2 text-decoration-none" onclick="showLoginForm()" role="button" style="cursor: pointer;">
                                        Gunakan login internal (jika Google bermasalah)
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Wrapper Form Login --}}
                        <div id="manualLoginForm" class="d-none">
                            <form method="POST" action="{{ route('login') }}" class="mt-3">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input primary" type="checkbox" name="remember" id="remember">
                                        <label class="form-check-label text-dark fs-3" for="remember">Remember Device</label>
                                    </div>
                                    <a class="text-danger fw-medium fs-2" href="javascript:void(0)" onclick="hideLoginForm()">Batal</a>
                                </div>

                                <button type="submit" class="btn btn-outline-secondary w-100 py-8 mb-4 rounded-2">Sign In Manual</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

            <script>
                function showLoginForm() {
                    const form = document.getElementById('manualLoginForm');
                    const control = document.getElementById('loginControl');

                    // Sembunyikan tombol dengan animasi fade out
                    control.classList.add('animate__fadeOut');

                    setTimeout(() => {
                        control.classList.add('d-none');
                        control.classList.remove('animate__fadeOut');

                        // Tampilkan form dengan animasi slide in up
                        form.classList.remove('d-none');
                        form.classList.add('animate__animated', 'animate__fadeInUp', 'animate__faster');
                    }, 200);
                }

                function hideLoginForm() {
                    const form = document.getElementById('manualLoginForm');
                    const control = document.getElementById('loginControl');

                    // Sembunyikan form
                    form.classList.add('animate__fadeOutDown');

                    setTimeout(() => {
                        form.classList.add('d-none');
                        form.classList.remove('animate__fadeInUp', 'animate__fadeOutDown', 'animate__animated');

                        // Tampilkan kembali tombol utama
                        control.classList.remove('d-none');
                        control.classList.add('animate__animated', 'animate__fadeIn');
                    }, 200);
                }

                @if($errors->any() || session('login_failed'))
                document.addEventListener("DOMContentLoaded", function() {
                    // Langsung tampilkan tanpa animasi jika error agar user cepat melihat feedback
                    document.getElementById('manualLoginForm').classList.remove('d-none');
                    document.getElementById('loginControl').classList.add('d-none');
                });
                @endif
            </script>

            @if (session('login_success'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil',
                        text: "{{ session('login_success') }}",
                        timer: 2000,
                        showConfirmButton: false
                    });
                });
            </script>
            @endif


            @if (session('login_failed'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal',
                        text: "{{ session('login_failed') }}",
                        timer: 2500,
                        showConfirmButton: false
                    });
                });
            </script>
            @endif
        </div>
    </div>
</div>
@endsection