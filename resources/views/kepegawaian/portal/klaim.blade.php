@extends('layouts.app')

@section('title', 'Klaim Akun Pegawai')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <i class="ti ti-user-shield text-primary" style="font-size: 48px;"></i>
                    </div>
                    <h3 class="fw-bold mb-2">Klaim Akun Kepegawaian</h3>
                    <p class="text-muted mb-4">Masukkan <strong>Nomor Induk / NIPY</strong> atau <strong>Nama Lengkap</strong> Anda yang terdaftar di sistem lembaga untuk melakukan klaim.</p>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('portal.slip.klaim') }}" method="POST" class="text-start">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Cari Berdasarkan NIPY atau Nama</label>
                            <input type="text" class="form-control" name="keyword" required placeholder="Contoh: 19910624 atau M. Ibnu Shina">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">Cari & Klaim Akun</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PILIHAN KARYAWAN KEMBAR -->
@if(session('multiple_results'))
<div class="modal fade show" id="modal-pilihan-karyawan" tabindex="-1" aria-hidden="true" style="display: block; background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning-subtle">
                <h5 class="modal-title fw-semibold text-warning-emphasis">Konfirmasi Identitas Anda</h5>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Ditemukan beberapa data dengan nama/nomor yang mirip. Silakan pilih profil yang benar:</p>
                
                <form action="{{ route('portal.slip.klaim.konfirmasi') }}" method="POST">
                    @csrf
                    <div class="list-group mb-3">
                        @foreach(session('multiple_results') as $kry)
                            <label class="list-group-item d-flex gap-3 align-items-center p-3" style="cursor: pointer;">
                                <input class="form-check-input flex-shrink-0" type="radio" name="karyawan_id" value="{{ $kry->id }}" required style="font-size: 1.2em;">
                                <span class="d-block text-start">
                                    <strong class="text-dark">{{ $kry->first_name }} {{ $kry->last_name }}</strong>
                                    <span class="d-block text-muted fs-2">NIPY: {{ $kry->id_user }} | Jabatan: {{ $kry->jabatan ?? '-' }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('portal.slip.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Gunakan Profil Ini</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
 @endif
@endsection