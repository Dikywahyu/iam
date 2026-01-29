@extends('layouts.auth')

@section('content')
<div class="position-relative overflow-hidden radial-gradient min-vh-100 w-100">
    <div class="position-relative z-index-5">
        <div class="row">
            <div class="col-xl-7 col-xxl-8">
                <a href="#" class="text-nowrap logo-img d-block px-4 py-9 w-100">
                    <img src="{{ asset('adm/assets/images/logos/dark-logo.svg') }}" class="dark-logo" alt="Logo-Dark" />
                    <img src="{{ asset('adm/assets/images/logos/light-logo.svg') }}" class="light-logo" alt="Logo-light" />
                </a>
                <div class="d-none d-xl-flex align-items-center justify-content-center h-n80">
                    <img src="{{ asset('adm/assets/images/backgrounds/login-security.svg') }}" alt="login" class="img-fluid" width="500">
                </div>
            </div>

            <div class="col-xl-5 col-xxl-4">
                <div class="authentication-login min-vh-100 bg-body row justify-content-center align-items-center p-4">
                    <div class="auth-max-width col-sm-8 col-md-6 col-xl-7 px-4">
                        <h2 class="mb-1 fs-7 fw-bolder">Welcome to CWCU</h2>
                        <p class="mb-7">Your Dashboard</p>

                        <div class="row">
                            <div class="col-12 mb-2 mb-sm-0">
                                <a class="btn text-dark border fw-normal d-flex align-items-center justify-content-center rounded-2 py-8" href="{{ route('login.google') }}" role="button">
                                    <img src="{{ asset('adm/assets/images/svgs/google-icon.svg') }} " alt="modernize-img" class="img-fluid me-2" width="18" height="18">
                                    <span class="flex-shrink-0">with Google</span>
                                </a>
                            </div>
                        </div>
                        <div class="position-relative text-center my-4">
                            <p class="mb-0 fs-4 px-3 d-inline-block bg-body text-dark z-index-5 position-relative">or sign
                                in
                                with</p>
                            <span class="border-top w-100 position-absolute top-50 start-50 translate-middle"></span>
                        </div>
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required autofocus>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="form-check">
                                    <input class="form-check-input primary" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label text-dark fs-3" for="remember">
                                        Remember this Device
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-8 mb-4 rounded-2">Sign In</button>


                        </form>
                    </div>
                </div>
            </div>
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