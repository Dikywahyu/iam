@extends('layouts.auth')

@section('title', 'Verifikasi Keaslian Dokumen - Integrated Academic Management')

@section('content')
<div class="forny-form">
    {{-- LOGO INSTANSI --}}
    <div class="mb-6 text-center forny-logo">
        <img src="https://cwcu.ac.id/theme/assets/img/logo.png" alt="Logo Instansi" style="max-height: 70px;">
    </div>
    
    {{-- HEADER STATUS VERIFIKASI --}}
    <div class="text-center mb-6">
         
        <h4 class="fw-bold text-success mb-1">DOKUMEN TERVERIFIKASI</h4>
        <p class="text-muted small">Sistem Pemeriksaan Keaslian Dokumen Resmi</p>
    </div>

    {{-- DETAIL INFORMASI DOKUMEN --}}
    <div class="table-responsive mb-4">
        <table class="table table-borderless align-middle mb-0" style="font-size: 14px;">
            <tr>
                <td class="fw-semibold text-muted py-2" width="40%">Nama Dokumen</td>
                <td class="fw-bold text-dark py-2">: {{ $doc->document_name }}</td>
            </tr>
            <tr>
                <td class="fw-semibold text-muted py-2">Penandatangan</td>
                <td class="fw-bold text-dark py-2">: {{ $doc->signer_name }}</td>
            </tr>
            <tr>
                <td class="fw-semibold text-muted py-2">Jabatan</td>
                <td class="py-2">: {{ $doc->signer_role }}</td>
            </tr>
            <tr>
                <td class="fw-semibold text-muted py-2">{{ $doc->identity_type }}</td>
                <td class="py-2">: {{ $doc->identity_number }}</td>
            </tr>
            <tr>
                <td class="fw-semibold text-muted py-2">Token Sistem</td>
                <td class="py-2">: <span class="badge bg-light text-dark border px-2 py-1">{{ $doc->token }}</span></td>
            </tr>
            <tr>
                <td class="fw-semibold text-muted py-2">Tanggal Terbit</td>
                <td class="py-2">: {{ $doc->created_at->translatedFormat('d F Y H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <hr class="my-4">

    {{-- TOMBOL AKSI / DOWNLOAD PDF --}}
    @if($doc->file_path)
        <div class="d-grid gap-2 mb-4">
            <a href="{{ route('document-validations.pdf', $doc->id) }}" target="_blank" class="btn btn-primary btn-block py-3 fw-bold text-white d-flex align-items-center justify-content-center gap-2 shadow-sm rounded-pill text-decoration-none">
                <i class="ti ti-file-check fs-4 text-white"></i> 
                <span class="text-white">Buka / Unduh Berkas PDF</span>
            </a>
        </div>
    @else
        <div class="alert alert-warning text-center small mb-4 py-2">
            <i class="ti ti-alert-triangle me-1"></i> Berkas PDF arsip belum diunggah oleh pihak terkait.
        </div>
    @endif

    {{-- FOOTER / STATISTIK SCAN --}}
    <div class="text-center text-muted small mt-4">
        <span class="border-top pt-3 d-block">
            Dokumen telah diakses <strong>{{ $doc->scanned_count }}x</strong> | Diproteksi dengan Enkripsi Digital
        </span>
    </div>
</div>
@endsection