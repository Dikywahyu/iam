@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8 d-flex align-items-stretch">
            <div
                class="card w-100 bg-primary-subtle overflow-hidden shadow-none">
                <div class="card-body position-relative">
                    <div class="row">
                        <div class="col-sm-7">
                            <div
                                class="d-flex align-items-center mb-7">
                                <div class="rounded-circle overflow-hidden me-6">
                                    <img
                                        src="{{ asset(auth()->user()->profile_photo ?? 'adm/assets/images/profile/user-1.jpg') }}"
                                        alt="modernize-img"
                                        width="40"
                                        height="40" />
                                </div>
                                <h5 class="fw-semibold mb-0 fs-5">
                                    Welcome back {{ auth()->user()->name  }}!<br>
                                    <small class="fw-lighter mb-1 d-block">{{ auth()->user()->getRoleNames()->first() }}</small>
                                </h5>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="border-end pe-4 border-muted border-opacity-10">
                                    <h3 class="mb-1 fw-semibold fs-8 d-flex align-content-center">{{ \Carbon\Carbon::now()->translatedFormat('d F') }}
                                    </h3>
                                    <p class="mb-0 text-dark">Today’s </p>
                                </div>
                                <div class="ps-4">
                                    <h3 class="mb-1 fw-semibold fs-8 d-flex align-content-center" id="clock">
                                    </h3>
                                    <p class="mb-0 text-dark">Clock</p>
                                </div>
                                @push('scripts')
                                <script>
                                    $(document).ready(function() {
                                        function updateClock() {
                                            const now = new Date();
                                            const hours = String(now.getHours()).padStart(2, '0');
                                            const minutes = String(now.getMinutes()).padStart(2, '0');
                                            const seconds = String(now.getSeconds()).padStart(2, '0');

                                            const time = `${hours}:${minutes}:${seconds}`;
                                            $('#clock').text(time);
                                        }

                                        // Perbarui jam setiap detik
                                        setInterval(updateClock, 1000);

                                        // Jalankan langsung saat halaman dimuat
                                        updateClock();
                                    });
                                </script>
                                @endpush
                            </div>
                        </div>
                        <div class="col-sm-5">
                            <div
                                class="welcome-bg-img mb-n7 text-end">
                                <img
                                    src="{{ asset('adm/assets/images/backgrounds/welcome-bg.svg') }}"
                                    alt="modernize-img"
                                    class="img-fluid" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4 d-flex align-items-stretch">

        </div>
        <div class="col-lg-12 col-xl-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">

                     
                </div>
            </div>
        </div>
    </div>



</div>
@endsection