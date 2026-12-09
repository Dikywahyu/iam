@extends('layouts.app')

@section('title', 'Campus Activity Feed')

@section('content')
@php
    $me = auth()->user();
    $myAvatar = $me->avatar ?: ('https://ui-avatars.com/api/?name=' . urlencode($me->name) . '&background=4f46e5&color=fff');
    $myRole = $me->getRoleNames()->first() ?? 'Pegawai';
    $myUnit = $me->karyawan?->unitKerja?->nama_unit ?? ($me->karyawan?->unit_kerja ?? 'Kampus CWCU');
    $myTitle = $me->karyawan?->jabatan ?? ($me->position_title ?? $myRole);
@endphp

<style>
    .campus-feed-shell {
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
    }
    .feed-sticky-col {
        position: sticky;
        top: 84px;
    }
    .composer-textarea {
        resize: none;
        border: 0;
        background: transparent;
        box-shadow: none !important;
        font-size: 0.98rem;
    }
    .mention-dropdown {
        position: absolute;
        left: 0;
        right: 0;
        top: 100%;
        z-index: 1050;
        max-height: 240px;
        overflow-y: auto;
    }
    .nav-feed-pill {
        transition: all 0.18s ease;
    }
    .nav-feed-pill.active,
    .nav-feed-pill:hover {
        background-color: rgba(79, 70, 229, 0.1) !important;
        color: #4f46e5 !important;
    }
</style>

<div class="container-fluid campus-feed-shell">
    <div class="row g-4">
        {{-- KOLOM KIRI: Profil Singkat, Statistik Pribadi & Navigasi --}}
        <div class="col-lg-3">
            <div class="feed-sticky-col d-flex flex-column gap-3">
                {{-- Kartu Profil --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-0">
                    <div style="height: 64px; background: linear-gradient(135deg, #4f46e5 0%, #2563eb 55%, #0ea5e9 100%);"></div>
                    <div class="card-body pt-0 px-4 pb-4 text-center">
                        <img src="{{ $myAvatar }}" alt="{{ $me->name }}" class="rounded-circle border border-3 border-white shadow-sm mb-2" width="72" height="72" style="margin-top: -36px; object-fit: cover;">
                        <h6 class="fw-bold text-dark mb-0">{{ $me->name }}</h6>
                        <small class="text-muted d-block">{{ $myTitle }}</small>
                        <span class="badge rounded-pill bg-primary-subtle text-primary mt-2 px-3 py-1 fw-semibold">
                            {{ $myRole }} &bull; {{ $myUnit }}
                        </span>

                        <div class="row g-2 mt-3 pt-3 border-top text-center">
                            <div class="col-4">
                                <div class="fw-bold fs-5 text-primary">{{ $stats['total_posts_month'] }}</div>
                                <small class="text-muted" style="font-size: 0.72rem;">Post Bulan Ini</small>
                            </div>
                            <div class="col-4 border-start border-end">
                                <div class="fw-bold fs-5 text-success">{{ $stats['streak_days'] }}h</div>
                                <small class="text-muted" style="font-size: 0.72rem;">Streak Aktif</small>
                            </div>
                            <div class="col-4">
                                <div class="fw-bold fs-5 text-warning">{{ $stats['reactions_received'] }}</div>
                                <small class="text-muted" style="font-size: 0.72rem;">Apresiasi</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Menu Navigasi Feed --}}
                <div class="card border-0 shadow-sm rounded-4 mb-0">
                    <div class="card-body p-3 d-flex flex-column gap-1">
                        <a href="{{ route('activity_feed.index', ['tab' => 'feed']) }}"
                           class="btn text-start rounded-3 px-3 py-2 fw-semibold d-flex align-items-center gap-2 nav-feed-pill {{ $activeTab === 'feed' ? 'active' : 'text-body' }}">
                            <iconify-icon icon="solar:home-smile-bold-duotone" class="fs-5"></iconify-icon>
                            <span>Beranda Feed</span>
                        </a>

                        <a href="{{ route('activity_feed.index', ['tab' => 'mine']) }}"
                           class="btn text-start rounded-3 px-3 py-2 fw-semibold d-flex align-items-center justify-content-between nav-feed-pill {{ $activeTab === 'mine' ? 'active' : 'text-body' }}">
                            <span class="d-flex align-items-center gap-2">
                                <iconify-icon icon="solar:user-circle-bold-duotone" class="fs-5"></iconify-icon>
                                <span>Aktivitas Saya</span>
                            </span>
                            @if($stats['collaborations_count'] > 0)
                                <span class="badge rounded-pill bg-primary-subtle text-primary">{{ $stats['collaborations_count'] }} kolab</span>
                            @endif
                        </a>

                        @if($isUnitLeader)
                            <a href="{{ route('activity_feed.index', ['tab' => 'unit']) }}"
                               class="btn text-start rounded-3 px-3 py-2 fw-semibold d-flex align-items-center gap-2 nav-feed-pill {{ $activeTab === 'unit' ? 'active' : 'text-body' }}">
                                <iconify-icon icon="solar:users-group-two-rounded-bold-duotone" class="fs-5"></iconify-icon>
                                <span>Pantauan Unit / Fakultas</span>
                            </a>
                        @endif

                        @if($canExecutive)
                            <a href="{{ route('activity_feed.executive') }}"
                               class="btn text-start rounded-3 px-3 py-2 fw-semibold d-flex align-items-center gap-2 nav-feed-pill text-body">
                                <iconify-icon icon="solar:chart-square-bold-duotone" class="fs-5 text-primary"></iconify-icon>
                                <span>Dashboard Eksekutif</span>
                            </a>
                        @endif

                        <button type="button"
                                class="btn text-start rounded-3 px-3 py-2 fw-semibold d-flex align-items-center gap-2 nav-feed-pill text-body"
                                data-bs-toggle="modal"
                                data-bs-target="#modalPersonalExport">
                            <iconify-icon icon="solar:printer-bold-duotone" class="fs-5 text-success"></iconify-icon>
                            <span>Rekap &amp; Export Pribadi</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM TENGAH: Quick Activity Composer & Timeline Feed --}}
        <div class="col-lg-6">
            {{-- Kotak Pembuatan Postingan --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <form id="form-create-post" enctype="multipart/form-data">
                        @csrf
                        <div class="d-flex align-items-start gap-3">
                            <img src="{{ $myAvatar }}" alt="{{ $me->name }}" class="rounded-circle border flex-shrink-0" width="44" height="44" style="object-fit: cover;">
                            <div class="flex-grow-1 position-relative">
                                <textarea
                                    id="composer-content"
                                    name="content"
                                    rows="3"
                                    class="form-control composer-textarea p-0"
                                    placeholder="Apa progres atau kegiatan Anda hari ini? Gunakan #tagar atau ketik @ untuk mention rekan kerja..."
                                    required></textarea>

                                {{-- Dropdown Autocomplete @Mention --}}
                                <div id="mention-dropdown" class="list-group shadow border rounded-3 mention-dropdown d-none"></div>
                            </div>
                        </div>

                        {{-- Chip Mention Terpilih --}}
                        <div id="selected-mentions-container" class="d-flex flex-wrap gap-1 mt-2"></div>

                        {{-- Hashtag Cepat --}}
                        <div class="d-flex flex-wrap align-items-center gap-1 mt-3 pt-2 border-top">
                            <small class="text-muted me-1">Tagar cepat:</small>
                            @foreach($suggestedHashtags as $sTag)
                                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0 fs-2 btn-insert-hashtag" data-tag="#{{ $sTag }}">
                                    #{{ $sTag }}
                                </button>
                            @endforeach
                        </div>

                        {{-- Preview Upload Foto & PDF --}}
                        <div id="composer-preview-images" class="row g-2 mt-2 d-none"></div>
                        <div id="composer-preview-doc" class="mt-2 d-none"></div>

                        {{-- Toolbar Bawah Composer --}}
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-3 border-top">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <label class="btn btn-sm btn-light border rounded-pill px-3 mb-0 cursor-pointer d-inline-flex align-items-center gap-1" title="Unggah maksimal 4 foto">
                                    <iconify-icon icon="solar:gallery-add-bold-duotone" class="fs-4 text-success"></iconify-icon>
                                    <span>Foto (Maks 4)</span>
                                    <input type="file" id="composer-images" name="images[]" accept="image/*" multiple class="d-none">
                                </label>

                                <label class="btn btn-sm btn-light border rounded-pill px-3 mb-0 cursor-pointer d-inline-flex align-items-center gap-1" title="Lampirkan 1 file PDF">
                                    <iconify-icon icon="solar:document-add-bold-duotone" class="fs-4 text-danger"></iconify-icon>
                                    <span>PDF</span>
                                    <input type="file" id="composer-document" name="document" accept="application/pdf" class="d-none">
                                </label>

                                <input type="date" name="activity_date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm rounded-pill w-auto" title="Tanggal kegiatan">
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <select name="visibility" class="form-select form-select-sm rounded-pill w-auto">
                                    <option value="public">🌐 Publik Kampus</option>
                                    <option value="unit">🏢 Internal Unit</option>
                                    <option value="leadership">🛡️ Khusus Pimpinan</option>
                                </select>
                                <button type="submit" id="btn-submit-post" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold shadow-sm">
                                    Posting
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Info Filter Aktif --}}
            @if($tagFilter || $roleFilter || $unitFilter || $search)
                <div class="alert alert-primary border-0 rounded-4 d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="small">
                        Filter aktif:
                        @if($tagFilter) <span class="badge bg-primary">#{{ $tagFilter }}</span> @endif
                        @if($roleFilter) <span class="badge bg-info">{{ $roleFilter }}</span> @endif
                        @if($unitFilter) <span class="badge bg-secondary">Unit #{{ $unitFilter }}</span> @endif
                        @if($search) <span class="badge bg-dark">"{{ $search }}"</span> @endif
                    </div>
                    <a href="{{ route('activity_feed.index', ['tab' => $activeTab]) }}" class="btn btn-sm btn-light rounded-pill px-3">Reset Filter</a>
                </div>
            @endif

            {{-- Timeline Feed --}}
            <div id="activity-feed-list">
                @forelse($posts as $post)
                    @include('activity_feed.partials.post-card', [
                        'post'             => $post,
                        'reactionsCatalog' => $reactionsCatalog,
                        'highlightPostId'  => $highlightPostId,
                    ])
                @empty
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center py-5">
                            <iconify-icon icon="solar:feed-bold-duotone" class="fs-1 text-primary mb-2"></iconify-icon>
                            <h5 class="fw-bold text-dark">Belum ada aktivitas ditemukan</h5>
                            <p class="text-muted mb-0">Jadilah yang pertama membagikan progres kerja Anda hari ini lewat kotak di atas!</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-3">
                {{ $posts->links() }}
            </div>
        </div>

        {{-- KOLOM KANAN: Filter Cepat, Topik Populer & Pegawai Paling Aktif --}}
        <div class="col-lg-3">
            <div class="feed-sticky-col d-flex flex-column gap-3">
                {{-- Filter Cepat --}}
                <div class="card border-0 shadow-sm rounded-4 mb-0">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <iconify-icon icon="solar:filter-bold-duotone" class="text-primary fs-5"></iconify-icon>
                            <span>Filter Cepat</span>
                        </h6>
                        <form method="GET" action="{{ route('activity_feed.index') }}" class="d-flex flex-column gap-2">
                            <input type="hidden" name="tab" value="{{ $activeTab }}">
                            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm rounded-pill px-3" placeholder="Cari kegiatan atau nama...">

                            <div class="btn-group btn-group-sm w-100" role="group">
                                <a href="{{ route('activity_feed.index', array_merge(request()->query(), ['role' => ''])) }}" class="btn {{ $roleFilter === '' ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
                                <a href="{{ route('activity_feed.index', array_merge(request()->query(), ['role' => 'Dosen'])) }}" class="btn {{ $roleFilter === 'Dosen' ? 'btn-primary' : 'btn-outline-primary' }}">Dosen</a>
                                <a href="{{ route('activity_feed.index', array_merge(request()->query(), ['role' => 'Tendik'])) }}" class="btn {{ $roleFilter === 'Tendik' ? 'btn-primary' : 'btn-outline-primary' }}">Tendik</a>
                            </div>

                            <select name="unit_id" class="form-select form-select-sm rounded-pill mt-1" onchange="this.form.submit()">
                                <option value="">Semua Unit / Fakultas</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}" {{ (int)$unitFilter === (int)$u->id ? 'selected' : '' }}>{{ $u->nama_unit }}</option>
                                @endforeach
                            </select>

                            <button type="submit" class="btn btn-sm btn-light border rounded-pill mt-1 fw-semibold">Cari di Feed</button>
                        </form>
                    </div>
                </div>

                {{-- Topik / Tagar Populer --}}
                <div class="card border-0 shadow-sm rounded-4 mb-0">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <iconify-icon icon="solar:hashtag-circle-bold-duotone" class="text-warning fs-5"></iconify-icon>
                            <span>Topik Populer Minggu Ini</span>
                        </h6>
                        <div class="d-flex flex-wrap gap-2">
                            @forelse($trendingTags as $t)
                                <a href="{{ route('activity_feed.index', ['tag' => $t['tag']]) }}"
                                   class="btn btn-sm btn-light border rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1">
                                    <span class="text-primary fw-semibold">#{{ $t['tag'] }}</span>
                                    <span class="badge rounded-pill bg-primary-subtle text-primary">{{ $t['count'] }}</span>
                                </a>
                            @empty
                                <small class="text-muted">Belum ada tagar minggu ini.</small>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Pegawai Paling Aktif --}}
                <div class="card border-0 shadow-sm rounded-4 mb-0">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <iconify-icon icon="solar:cup-star-bold-duotone" class="text-success fs-5"></iconify-icon>
                            <span>Pegawai Paling Aktif</span>
                        </h6>
                        <div class="d-flex flex-column gap-3">
                            @forelse($mostActive as $rank => $row)
                                @php
                                    $actAuthor = $row->author;
                                    $actAvatar = $actAuthor->avatar ?: ('https://ui-avatars.com/api/?name=' . urlencode($actAuthor->name) . '&background=4f46e5&color=fff');
                                    $actUnit = $actAuthor->karyawan?->unitKerja?->nama_unit ?? ($actAuthor->karyawan?->unit_kerja ?? '-');
                                @endphp
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                                        <img src="{{ $actAvatar }}" alt="{{ $actAuthor->name }}" class="rounded-circle flex-shrink-0" width="36" height="36" style="object-fit: cover;">
                                        <div style="min-width: 0;">
                                            <div class="fw-semibold small text-dark text-truncate">{{ $actAuthor->name }}</div>
                                            <small class="text-muted d-block text-truncate">{{ $actUnit }}</small>
                                        </div>
                                    </div>
                                    <span class="badge rounded-pill bg-success-subtle text-success fw-bold flex-shrink-0">{{ $row->total_posts }} post</span>
                                </div>
                            @empty
                                <small class="text-muted">Belum ada aktivitas bulan ini.</small>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Lightbox Foto --}}
<div class="modal fade" id="modalLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-transparent shadow-none">
            <div class="modal-body p-0 text-center position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 bg-dark rounded-circle p-2" data-bs-dismiss="modal"></button>
                <img id="lightbox-img" src="" alt="" class="img-fluid rounded-4 shadow-lg" style="max-height: 82vh;">
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit Postingan --}}
<div class="modal fade" id="modalEditPost" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Aktivitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-edit-post">
                <div class="modal-body">
                    <input type="hidden" id="edit-post-id">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Narasi Kegiatan</label>
                        <textarea id="edit-post-content" rows="4" class="form-control" required></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold small">Visibilitas</label>
                        <select id="edit-post-visibility" class="form-select">
                            <option value="public">🌐 Publik Kampus</option>
                            <option value="unit">🏢 Internal Unit</option>
                            <option value="leadership">🛡️ Khusus Pimpinan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Export Rekap Pribadi --}}
<div class="modal fade" id="modalPersonalExport" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Cetak / Export Rekap Pribadi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="GET" action="{{ route('activity_feed.export') }}" target="_blank">
                <input type="hidden" name="scope" value="personal">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Dari Tanggal</label>
                            <input type="date" name="date_from" class="form-control" value="{{ date('Y-m-01') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Sampai Tanggal</label>
                            <input type="date" name="date_to" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Format Laporan</label>
                            <select name="format" class="form-select">
                                <option value="pdf">Cetak / Simpan PDF</option>
                                <option value="excel">Download Excel (.xls)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Generate Rekap</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $feedJsConfig = [
        'storeUrl'      => route('activity_feed.posts.store'),
        'mentionUrl'    => route('activity_feed.mentions.users'),
        'basePostUrl'   => url('/campus-feed/posts'),
        'baseCommentUrl'=> url('/campus-feed/comments'),
        'csrfToken'     => csrf_token(),
    ];
@endphp
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cfg = @json($feedJsConfig);
    const composer = document.getElementById('composer-content');
    const mentionDropdown = document.getElementById('mention-dropdown');
    const mentionsContainer = document.getElementById('selected-mentions-container');
    const selectedMentions = new Map();

    // 1. Insert hashtag cepat
    document.querySelectorAll('.btn-insert-hashtag').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const tag = btn.getAttribute('data-tag');
            if (!composer) return;
            const sep = composer.value.length > 0 && !composer.value.endsWith(' ') ? ' ' : '';
            composer.value += sep + tag + ' ';
            composer.focus();
        });
    });

    // 2. Autocomplete @mention
    function renderMentionChips() {
        if (!mentionsContainer) return;
        mentionsContainer.innerHTML = '';
        selectedMentions.forEach(function (name, id) {
            const chip = document.createElement('span');
            chip.className = 'badge rounded-pill bg-primary-subtle text-primary px-2 py-1 d-inline-flex align-items-center gap-1';
            chip.innerHTML = `<span>@${name}</span>
                <input type="hidden" name="mentioned_user_ids[]" value="${id}">
                <button type="button" class="btn-close" style="font-size: 0.6rem;" data-remove-id="${id}"></button>`;
            mentionsContainer.appendChild(chip);
        });
    }

    if (mentionsContainer) {
        mentionsContainer.addEventListener('click', function (e) {
            const remId = e.target.getAttribute('data-remove-id');
            if (remId) {
                selectedMentions.delete(String(remId));
                renderMentionChips();
            }
        });
    }

    let mentionTimer = null;
    if (composer && mentionDropdown) {
        composer.addEventListener('input', function () {
            const cursorPos = composer.selectionStart || composer.value.length;
            const textBefore = composer.value.slice(0, cursorPos);
            const match = textBefore.match(/@([A-Za-z0-9_.\- ]{0,25})$/);

            if (!match) {
                mentionDropdown.classList.add('d-none');
                return;
            }

            const q = match[1].trim();
            clearTimeout(mentionTimer);
            mentionTimer = setTimeout(function () {
                fetch(`${cfg.mentionUrl}?q=${encodeURIComponent(q)}`, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(data => {
                    const users = data.users || [];
                    if (users.length === 0) {
                        mentionDropdown.classList.add('d-none');
                        return;
                    }
                    mentionDropdown.innerHTML = users.map(u => `
                        <button type="button" class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2 mention-pick-btn" data-id="${u.id}" data-name="${u.name}">
                            <img src="${u.avatar}" class="rounded-circle flex-shrink-0" width="28" height="28" style="object-fit: cover;">
                            <div class="text-start">
                                <div class="fw-semibold small text-dark">${u.name}</div>
                                <small class="text-muted">${u.role} &bull; ${u.unit}</small>
                            </div>
                        </button>
                    `).join('');
                    mentionDropdown.classList.remove('d-none');
                });
            }, 180);
        });

        mentionDropdown.addEventListener('click', function (e) {
            const btn = e.target.closest('.mention-pick-btn');
            if (!btn) return;
            const uid = btn.getAttribute('data-id');
            const uname = btn.getAttribute('data-name');
            const cursorPos = composer.selectionStart || composer.value.length;
            const textBefore = composer.value.slice(0, cursorPos);
            const textAfter = composer.value.slice(cursorPos);
            composer.value = textBefore.replace(/@([A-Za-z0-9_.\- ]{0,25})$/, `@${uname} `) + textAfter;
            selectedMentions.set(String(uid), uname);
            renderMentionChips();
            mentionDropdown.classList.add('d-none');
            composer.focus();
        });
    }

    // 3. Preview Gambar & PDF
    const imgInput = document.getElementById('composer-images');
    const docInput = document.getElementById('composer-document');
    const previewImgBox = document.getElementById('composer-preview-images');
    const previewDocBox = document.getElementById('composer-preview-doc');

    if (imgInput && previewImgBox) {
        imgInput.addEventListener('change', function () {
            const files = Array.from(imgInput.files || []).slice(0, 4);
            if (files.length === 0) {
                previewImgBox.classList.add('d-none');
                previewImgBox.innerHTML = '';
                return;
            }
            previewImgBox.innerHTML = '';
            previewImgBox.classList.remove('d-none');
            files.forEach(function (file) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    const col = document.createElement('div');
                    col.className = 'col-3';
                    col.innerHTML = `<img src="${ev.target.result}" class="w-100 rounded-3 border" style="height: 76px; object-fit: cover;">`;
                    previewImgBox.appendChild(col);
                };
                reader.readAsDataURL(file);
            });
        });
    }

    if (docInput && previewDocBox) {
        docInput.addEventListener('change', function () {
            const file = docInput.files && docInput.files[0];
            if (!file) {
                previewDocBox.classList.add('d-none');
                previewDocBox.innerHTML = '';
                return;
            }
            previewDocBox.classList.remove('d-none');
            previewDocBox.innerHTML = `<span class="badge bg-danger-subtle text-danger px-3 py-2">📄 ${file.name}</span>`;
        });
    }

    // 4. Submit Post Baru (AJAX)
    const formCreate = document.getElementById('form-create-post');
    if (formCreate) {
        formCreate.addEventListener('submit', function (e) {
            e.preventDefault();
            const submitBtn = document.getElementById('btn-submit-post');
            const fd = new FormData(formCreate);

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';
            }

            fetch(cfg.storeUrl, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': cfg.csrfToken },
                body: fd
            })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Gagal mengirim postingan.');
                return data;
            })
            .then(data => {
                const list = document.getElementById('activity-feed-list');
                if (list && data.post_html) {
                    list.insertAdjacentHTML('afterbegin', data.post_html);
                }
                formCreate.reset();
                selectedMentions.clear();
                renderMentionChips();
                if (previewImgBox) { previewImgBox.classList.add('d-none'); previewImgBox.innerHTML = ''; }
                if (previewDocBox) { previewDocBox.classList.add('d-none'); previewDocBox.innerHTML = ''; }
                Swal.fire({ icon: 'success', title: 'Dipublikasikan!', text: data.message, timer: 1800, showConfirmButton: false });
            })
            .catch(err => {
                Swal.fire('Gagal', err.message || 'Terjadi kesalahan saat posting.', 'error');
            })
            .finally(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Posting';
                }
            });
        });
    }

    // 5. Event Delegation untuk Reaksi, Komentar, Edit, Delete, Lightbox
    document.addEventListener('click', function (e) {
        const lightBtn = e.target.closest('.btn-open-lightbox');
        if (lightBtn) {
            document.getElementById('lightbox-img').src = lightBtn.getAttribute('data-img-url');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalLightbox')).show();
            return;
        }

        const reactBtn = e.target.closest('.btn-react-post');
        if (reactBtn) {
            const postId = reactBtn.getAttribute('data-post-id');
            const rType = reactBtn.getAttribute('data-reaction');
            fetch(`${cfg.basePostUrl}/${postId}/react`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': cfg.csrfToken },
                body: JSON.stringify({ reaction_type: rType })
            })
            .then(r => r.json())
            .then(data => {
                if (data.status !== 'success') return;
                const card = document.getElementById(`activity-post-${postId}`);
                if (!card) return;
                card.querySelectorAll('.btn-react-post').forEach(btn => {
                    const key = btn.getAttribute('data-reaction');
                    const count = (data.counts && data.counts[key]) ? data.counts[key] : 0;
                    const active = data.user_reaction === key;
                    btn.className = `btn btn-sm rounded-pill px-2 py-1 btn-react-post ${active ? 'btn-primary text-white' : 'btn-light text-body border'}`;
                    const badge = btn.querySelector('.reaction-count');
                    if (badge) {
                        badge.textContent = count;
                        badge.className = `ms-1 badge rounded-pill ${active ? 'bg-white text-primary' : 'bg-secondary-subtle text-dark'} reaction-count`;
                    }
                });
            });
            return;
        }

        const editBtn = e.target.closest('.btn-edit-post');
        if (editBtn) {
            document.getElementById('edit-post-id').value = editBtn.getAttribute('data-post-id');
            document.getElementById('edit-post-content').value = editBtn.getAttribute('data-content');
            document.getElementById('edit-post-visibility').value = editBtn.getAttribute('data-visibility');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditPost')).show();
            return;
        }

        const delBtn = e.target.closest('.btn-delete-post');
        if (delBtn) {
            const postId = delBtn.getAttribute('data-post-id');
            Swal.fire({
                title: 'Hapus Postingan?',
                text: 'Aktivitas yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(res => {
                if (!res.isConfirmed) return;
                fetch(`${cfg.basePostUrl}/${postId}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': cfg.csrfToken }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        document.getElementById(`activity-post-${postId}`)?.remove();
                    }
                });
            });
            return;
        }

        const delCommentBtn = e.target.closest('.btn-delete-comment');
        if (delCommentBtn) {
            const commentId = delCommentBtn.getAttribute('data-comment-id');
            const postId = delCommentBtn.getAttribute('data-post-id');
            fetch(`${cfg.baseCommentUrl}/${commentId}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': cfg.csrfToken }
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById(`comment-item-${commentId}`)?.remove();
                    const card = document.getElementById(`activity-post-${postId}`);
                    if (card) {
                        const cEl = card.querySelector('.comments-count-num');
                        if (cEl) cEl.textContent = data.comments_count;
                    }
                }
            });
        }
    });

    // Submit Edit Post
    const formEdit = document.getElementById('form-edit-post');
    if (formEdit) {
        formEdit.addEventListener('submit', function (e) {
            e.preventDefault();
            const postId = document.getElementById('edit-post-id').value;
            fetch(`${cfg.basePostUrl}/${postId}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': cfg.csrfToken },
                body: JSON.stringify({
                    content: document.getElementById('edit-post-content').value,
                    visibility: document.getElementById('edit-post-visibility').value
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    window.location.reload();
                }
            });
        });
    }

    // Submit Komentar
    document.addEventListener('submit', function (e) {
        const form = e.target.closest('.form-add-comment');
        if (!form) return;
        e.preventDefault();
        const postId = form.getAttribute('data-post-id');
        const input = form.querySelector('input[name="comment"]');
        const commentText = (input?.value || '').trim();
        if (!commentText) return;

        fetch(`${cfg.basePostUrl}/${postId}/comments`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': cfg.csrfToken },
            body: JSON.stringify({ comment: commentText })
        })
        .then(r => r.json())
        .then(data => {
            if (data.status !== 'success') return;
            const list = document.getElementById(`comments-list-${postId}`);
            if (list) {
                list.querySelector('.no-comment-placeholder')?.remove();
                const c = data.comment;
                list.insertAdjacentHTML('beforeend', `
                    <div class="d-flex align-items-start gap-2 bg-white p-2 rounded-3 border comment-item" id="comment-item-${c.id}">
                        <img src="${c.avatar}" class="rounded-circle flex-shrink-0" width="30" height="30" style="object-fit: cover;">
                        <div class="flex-grow-1" style="min-width: 0;">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="fw-semibold small text-dark">${c.user_name}</span>
                                <div class="d-flex align-items-center gap-2">
                                    <small class="text-muted" style="font-size: 0.72rem;">${c.time_human}</small>
                                    <button type="button" class="btn btn-link btn-sm p-0 text-danger btn-delete-comment" data-comment-id="${c.id}" data-post-id="${postId}">
                                        <iconify-icon icon="solar:trash-bin-2-line-duotone" class="fs-4"></iconify-icon>
                                    </button>
                                </div>
                            </div>
                            <div class="small text-body mt-1">${c.comment}</div>
                        </div>
                    </div>
                `);
            }
            const card = document.getElementById(`activity-post-${postId}`);
            if (card) {
                const cEl = card.querySelector('.comments-count-num');
                if (cEl) cEl.textContent = data.comments_count;
            }
            if (input) input.value = '';
        });
    });
});
</script>
@endpush
