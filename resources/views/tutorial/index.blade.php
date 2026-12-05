@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- Header Banner Ramah Pengguna --}}
    <div class="card border-0 shadow-sm mb-4 overflow-hidden">
        <div class="card-body p-4 p-lg-5" style="background: linear-gradient(135deg, rgba(var(--bs-primary-rgb), 0.12) 0%, rgba(var(--bs-info-rgb), 0.08) 100%);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-primary-subtle text-primary fw-semibold small mb-3">
                        <iconify-icon icon="solar:book-bookmark-bold-duotone" class="fs-5"></iconify-icon>
                        <span>Pusat Bantuan &amp; Panduan Pengguna</span>
                    </div>
                    <h2 class="fw-bold mb-2 text-body">
                        Halo, {{ auth()->user()->name ?? 'Pengguna' }}!
                    </h2>
                    <p class="text-muted mb-3 fs-6" style="max-width: 680px;">
                        Halaman ini berisi panduan langkah demi langkah dengan bahasa yang sederhana.
                        @if($isSuperAdmin)
                            Karena Anda login sebagai <strong>Super Admin</strong>, seluruh panduan sistem ditampilkan di bawah ini.
                        @else
                            Panduan yang tampil di halaman ini <strong>disesuaikan khusus dengan peran (role) akun Anda</strong>, sehingga Anda hanya melihat fitur yang memang dapat Anda gunakan.
                        @endif
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="small text-muted fw-semibold me-1">Peran aktif Anda:</span>
                        @forelse($userRoles as $roleName)
                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                                <iconify-icon icon="solar:user-check-rounded-line-duotone" class="me-1 align-middle"></iconify-icon>
                                {{ $roleName }}
                            </span>
                        @empty
                            <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-2">Pengguna Umum</span>
                        @endforelse

                        @if($isUnitPj)
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                <iconify-icon icon="solar:shield-user-line-duotone" class="me-1 align-middle"></iconify-icon>
                                Penanggung Jawab Unit Kerja
                            </span>
                        @endif
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="p-3 rounded-3 border bg-body shadow-sm text-start">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                                <iconify-icon icon="solar:lightbulb-bolt-line-duotone" class="fs-4"></iconify-icon>
                            </div>
                            <div>
                                <div class="fw-bold text-body">Tersedia {{ $tutorials->count() }} Panduan</div>
                                <small class="text-muted">Pilih kategori di bawah atau ketik kata kunci fitur yang ingin Anda pelajari.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Pencarian & Filter Kategori --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 text-muted">
                            <iconify-icon icon="solar:magnifer-line-duotone" class="fs-5"></iconify-icon>
                        </span>
                        <input
                            type="text"
                            id="tutorial-search"
                            class="form-control border-start-0 ps-0"
                            placeholder="Cari panduan (contoh: cuti, izin, gaji, persetujuan, password)..."
                            autocomplete="off"
                        >
                        <button type="button" id="tutorial-clear-search" class="btn btn-outline-secondary d-none" title="Hapus pencarian">
                            Reset
                        </button>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end" id="tutorial-category-pills">
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 tutorial-cat-btn active" data-category="all">
                            Semua ({{ $tutorials->count() }})
                        </button>
                        @foreach($categories as $category)
                            @php
                                $catCount = $tutorials->where('category', $category)->count();
                            @endphp
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 tutorial-cat-btn" data-category="{{ $category }}">
                                {{ $category }} ({{ $catCount }})
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Kartu Tutorial --}}
    <div class="row g-4" id="tutorial-cards-container">
        @forelse($tutorials as $item)
            @php
                $color = $item['color'] ?? 'primary';
                $searchBlob = mb_strtolower(
                    ($item['title'] ?? '') . ' ' .
                    ($item['category'] ?? '') . ' ' .
                    ($item['audience'] ?? '') . ' ' .
                    ($item['summary'] ?? '') . ' ' .
                    implode(' ', $item['steps'] ?? []) . ' ' .
                    ($item['tip'] ?? '')
                );
            @endphp
            <div class="col-12 col-xl-6 tutorial-card-wrapper" data-category="{{ $item['category'] }}" data-search="{{ $searchBlob }}">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4 d-flex flex-column">
                        {{-- Kepala Kartu --}}
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="rounded-3 bg-{{ $color }}-subtle text-{{ $color }} d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                                <iconify-icon icon="{{ $item['icon'] }}" class="fs-3"></iconify-icon>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="badge bg-{{ $color }}-subtle text-{{ $color }} fw-semibold">
                                        {{ $item['category'] }}
                                    </span>
                                    <span class="badge bg-body-secondary text-body-secondary fw-normal">
                                        Untuk: {{ $item['audience'] }}
                                    </span>
                                </div>
                                <h5 class="fw-bold mb-0 text-body">{{ $item['title'] }}</h5>
                            </div>
                        </div>

                        {{-- Ringkasan Singkat --}}
                        <p class="text-muted mb-3">{{ $item['summary'] }}</p>

                        {{-- Langkah-langkah Bernomor --}}
                        <div class="rounded-3 p-3 mb-3 border flex-grow-1" style="background-color: var(--bs-tertiary-bg); border-color: var(--bs-border-color) !important;">
                            <div class="small fw-bold text-uppercase text-muted mb-2" style="letter-spacing: 0.04em;">
                                Langkah Mudah:
                            </div>
                            <ol class="ps-3 mb-0 d-flex flex-column gap-2">
                                @foreach($item['steps'] as $stepText)
                                    <li class="text-body" style="line-height: 1.55;">{{ $stepText }}</li>
                                @endforeach
                            </ol>
                        </div>

                        {{-- Tips Ramah Pengguna --}}
                        @if(!empty($item['tip']))
                            <div class="alert alert-{{ $color }} bg-{{ $color }}-subtle border-0 text-body py-2 px-3 mb-3 d-flex align-items-start gap-2 small">
                                <iconify-icon icon="solar:info-circle-bold-duotone" class="fs-5 text-{{ $color }} flex-shrink-0 mt-1"></iconify-icon>
                                <div>
                                    <strong>Tips:</strong> {{ $item['tip'] }}
                                </div>
                            </div>
                        @endif

                        {{-- Tombol Aksi Langsung --}}
                        @if(!empty($item['action_url']))
                            <div class="mt-auto pt-2 d-flex justify-content-end">
                                <a href="{{ $item['action_url'] }}" class="btn btn-sm btn-{{ $color }} d-inline-flex align-items-center gap-2 px-3">
                                    <span>{{ $item['action_label'] ?? 'Buka Menu Ini' }}</span>
                                    <iconify-icon icon="solar:arrow-right-line-duotone" class="fs-5"></iconify-icon>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <iconify-icon icon="solar:book-minimalistic-line-duotone" class="fs-1 text-muted mb-2"></iconify-icon>
                        <h5 class="fw-bold">Belum ada panduan untuk akun Anda</h5>
                        <p class="text-muted mb-0">Silakan hubungi administrator apabila Anda membutuhkan akses fitur tambahan.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Empty State Pencarian --}}
    <div id="tutorial-empty-state" class="card border-0 shadow-sm mt-4 d-none">
        <div class="card-body text-center py-5">
            <iconify-icon icon="solar:magnifer-zoom-out-line-duotone" class="fs-1 text-muted mb-2"></iconify-icon>
            <h5 class="fw-bold text-body">Panduan tidak ditemukan</h5>
            <p class="text-muted mb-3">Coba gunakan kata kunci lain yang lebih umum, atau tampilkan semua kategori.</p>
            <button type="button" id="tutorial-reset-all" class="btn btn-primary btn-sm px-3">
                Tampilkan Semua Panduan
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('tutorial-search');
    const clearBtn = document.getElementById('tutorial-clear-search');
    const resetAllBtn = document.getElementById('tutorial-reset-all');
    const catButtons = document.querySelectorAll('.tutorial-cat-btn');
    const cards = document.querySelectorAll('.tutorial-card-wrapper');
    const emptyState = document.getElementById('tutorial-empty-state');

    let activeCategory = 'all';

    function applyFilter() {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        let visibleCount = 0;

        if (clearBtn) {
            clearBtn.classList.toggle('d-none', keyword.length === 0);
        }

        cards.forEach(function (card) {
            const cardCat = card.getAttribute('data-category') || '';
            const cardText = card.getAttribute('data-search') || '';

            const matchCategory = activeCategory === 'all' || cardCat === activeCategory;
            const matchKeyword = keyword === '' || cardText.includes(keyword);

            const isVisible = matchCategory && matchKeyword;
            card.classList.toggle('d-none', !isVisible);
            if (isVisible) {
                visibleCount++;
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('d-none', visibleCount > 0 || cards.length === 0);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            applyFilter();
            searchInput.focus();
        });
    }

    if (resetAllBtn) {
        resetAllBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            activeCategory = 'all';
            catButtons.forEach(function (btn) {
                const isAll = btn.getAttribute('data-category') === 'all';
                btn.classList.toggle('btn-primary', isAll);
                btn.classList.toggle('active', isAll);
                btn.classList.toggle('btn-outline-secondary', !isAll);
            });
            applyFilter();
        });
    }

    catButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activeCategory = btn.getAttribute('data-category') || 'all';
            catButtons.forEach(function (other) {
                const isCurrent = other === btn;
                other.classList.toggle('btn-primary', isCurrent);
                other.classList.toggle('active', isCurrent);
                other.classList.toggle('btn-outline-secondary', !isCurrent);
            });
            applyFilter();
        });
    });
});
</script>
@endpush
