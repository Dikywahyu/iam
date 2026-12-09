@php
    $author = $post->author;
    $authorName = $author?->name ?? 'Pengguna';
    $authorAvatar = $author?->avatar ?: ('https://ui-avatars.com/api/?name=' . urlencode($authorName) . '&background=4f46e5&color=fff');
    $authorRole = $author?->getRoleNames()->first() ?? 'Pegawai';
    $authorUnit = $post->unitKerja?->nama_unit ?? ($author?->karyawan?->unitKerja?->nama_unit ?? ($author?->karyawan?->unit_kerja ?? 'Kampus CWCU'));
    $authorTitle = $author?->karyawan?->jabatan ?? ($author?->position_title ?? $authorRole);

    $canManage = (int) $post->user_id === (int) auth()->id()
        || \App\Services\ActivityFeed\ActivityFeedService::isSuperAdmin(auth()->user());

    $visBadge = match ($post->visibility) {
        'unit'       => ['label' => 'Internal Unit', 'class' => 'bg-info-subtle text-info', 'icon' => 'solar:users-group-rounded-bold-duotone'],
        'leadership' => ['label' => 'Khusus Pimpinan', 'class' => 'bg-warning-subtle text-warning', 'icon' => 'solar:shield-user-bold-duotone'],
        default      => ['label' => 'Publik Kampus', 'class' => 'bg-success-subtle text-success', 'icon' => 'solar:global-bold-duotone'],
    };

    $images = $post->attachments->where('file_type', 'image')->values();
    $documents = $post->attachments->where('file_type', 'document')->values();
    $reactionCounts = $post->reactions->groupBy('reaction_type')->map->count();
    $myReaction = optional($post->reactions->firstWhere('user_id', auth()->id()))->reaction_type;

    $isHighlighted = !empty($highlightPostId) && (int) $highlightPostId === (int) $post->id;
    $isBackdatedActivity = $post->activity_date && $post->activity_date->toDateString() !== $post->created_at->toDateString();

    $editPayload = [
        'id'               => $post->id,
        'content'          => $post->content,
        'visibility'       => $post->visibility,
        'activity_date'    => $post->activity_date ? $post->activity_date->toDateString() : $post->created_at->toDateString(),
        'created_at_label' => $post->created_at->translatedFormat('d M Y H:i'),
        'mentions'         => $post->mentions->map(fn ($m) => $m->mentionedUser ? ['id' => $m->mentionedUser->id, 'name' => $m->mentionedUser->name] : null)->filter()->values()->all(),
        'attachments'      => $post->attachments->map(fn ($a) => [
            'id'            => $a->id,
            'file_type'     => $a->file_type,
            'original_name' => $a->original_name ?? basename($a->file_path),
            'url'           => asset('storage/' . $a->file_path),
        ])->values()->all(),
    ];

    // Format konten agar #hashtag menjadi link filter dan @mention disorot
    $escapedContent = e($post->content);
    $formattedContent = preg_replace_callback('/#([A-Za-z0-9_]+)/u', function ($m) {
        $tag = $m[1];
        $url = route('activity_feed.index', ['tag' => $tag]);
        return '<a href="' . $url . '" class="text-primary fw-semibold text-decoration-none">#' . $tag . '</a>';
    }, $escapedContent);
    $formattedContent = nl2br($formattedContent);
@endphp

<div class="card border-0 shadow-sm mb-3 rounded-4 activity-post-card {{ $isHighlighted ? 'border border-2 border-primary' : '' }}"
     id="activity-post-{{ $post->id }}"
     data-post-id="{{ $post->id }}">
    <div class="card-body p-4">
        {{-- Header Author --}}
        <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $authorAvatar }}" alt="{{ $authorName }}" class="rounded-circle border flex-shrink-0" width="46" height="46" style="object-fit: cover;">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h6 class="fw-bold mb-0 text-dark">{{ $authorName }}</h6>
                        <span class="badge rounded-pill bg-primary-subtle text-primary fs-1 fw-semibold">{{ $authorRole }}</span>
                        @if($isHighlighted)
                            <span class="badge rounded-pill bg-primary text-white fs-1">Disorot dari Notifikasi</span>
                        @endif
                    </div>
                    <div class="small text-muted">
                        {{ $authorTitle }} &bull; {{ $authorUnit }}
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                        <span class="badge rounded-pill bg-light text-dark border fs-1 d-inline-flex align-items-center gap-1" title="Waktu posting tercatat otomatis oleh sistem">
                            <iconify-icon icon="solar:clock-circle-line-duotone" class="fs-3 text-primary"></iconify-icon>
                            <span>Posting: {{ $post->created_at->translatedFormat('d M Y H:i') }} ({{ $post->created_at->diffForHumans() }})</span>
                        </span>
                        @if($post->activity_date)
                            <span class="badge rounded-pill {{ $isBackdatedActivity ? 'bg-warning-subtle text-warning border border-warning-subtle' : 'bg-primary-subtle text-primary' }} fs-1 d-inline-flex align-items-center gap-1" title="Tanggal pelaksanaan kegiatan">
                                <iconify-icon icon="solar:calendar-mark-line-duotone" class="fs-3"></iconify-icon>
                                <span>Kegiatan: {{ $post->activity_date->translatedFormat('d M Y') }}@if($isBackdatedActivity) &bull; Susulan @endif</span>
                            </span>
                        @endif
                        @if($post->is_edited)
                            <small class="text-muted"><em>(diedit)</em></small>
                        @endif
                        <span class="badge rounded-pill {{ $visBadge['class'] }} fs-1 d-inline-flex align-items-center gap-1">
                            <iconify-icon icon="{{ $visBadge['icon'] }}" class="fs-3"></iconify-icon>
                            <span>{{ $visBadge['label'] }}</span>
                        </span>
                    </div>
                </div>
            </div>

            @if($canManage)
                <div class="dropdown">
                    <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <iconify-icon icon="solar:menu-dots-bold" class="fs-5 text-muted"></iconify-icon>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li>
                            <button type="button"
                                class="dropdown-item d-flex align-items-center gap-2 btn-edit-post"
                                data-post-id="{{ $post->id }}"
                                data-edit-payload="{{ e(json_encode($editPayload)) }}">
                                <iconify-icon icon="solar:pen-new-square-line-duotone" class="text-primary"></iconify-icon>
                                <span>Edit Postingan</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                class="dropdown-item d-flex align-items-center gap-2 text-danger btn-delete-post"
                                data-post-id="{{ $post->id }}">
                                <iconify-icon icon="solar:trash-bin-trash-line-duotone"></iconify-icon>
                                <span>Hapus Postingan</span>
                            </button>
                        </li>
                    </ul>
                </div>
            @endif
        </div>

        {{-- Narasi Konten --}}
        <div class="mb-3 text-body post-content-body" style="font-size: 0.96rem; line-height: 1.65;">
            {!! $formattedContent !!}
        </div>

        {{-- Chip Kolaborator (@Mention) --}}
        @if($post->mentions->isNotEmpty())
            <div class="d-flex flex-wrap align-items-center gap-1 mb-3">
                <small class="text-muted fw-semibold me-1">
                    <iconify-icon icon="solar:user-plus-rounded-bold-duotone" class="text-primary align-middle"></iconify-icon>
                    Bersama:
                </small>
                @foreach($post->mentions as $mention)
                    @if($mention->mentionedUser)
                        <span class="badge rounded-pill bg-indigo-subtle bg-primary-subtle text-primary fw-semibold px-2 py-1">
                            {{ '@' . $mention->mentionedUser->name }}
                        </span>
                    @endif
                @endforeach
            </div>
        @endif

        {{-- Grid Foto Otomatis (1 - 4 Foto ala Instagram / Threads) --}}
        @if($images->isNotEmpty())
            @php
                $imgCount = $images->count();
                $gridClass = match ($imgCount) {
                    1 => 'row-cols-1',
                    2 => 'row-cols-2',
                    default => 'row-cols-2',
                };
            @endphp
            <div class="row {{ $gridClass }} g-2 mb-3">
                @foreach($images as $idx => $img)
                    @php
                        $imgUrl = asset('storage/' . $img->file_path);
                        $colSpanClass = ($imgCount === 3 && $idx === 0) ? 'col-12' : '';
                        $heightStyle = $imgCount === 1 ? 'max-height: 380px;' : 'height: 210px;';
                    @endphp
                    <div class="{{ $colSpanClass }}">
                        <a href="javascript:void(0)" class="d-block rounded-3 overflow-hidden border bg-light btn-open-lightbox" data-img-url="{{ $imgUrl }}" data-img-title="{{ $img->original_name ?? 'Foto Kegiatan' }}">
                            <img src="{{ $imgUrl }}" alt="{{ $img->original_name ?? 'Foto Kegiatan' }}" class="w-100" style="{{ $heightStyle }} object-fit: cover;">
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Lampiran Dokumen PDF --}}
        @if($documents->isNotEmpty())
            <div class="d-flex flex-column gap-2 mb-3">
                @foreach($documents as $doc)
                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" rel="noopener noreferrer"
                       class="p-2 px-3 rounded-3 border bg-light-subtle d-flex align-items-center justify-content-between text-decoration-none">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <span class="p-2 rounded-2 bg-danger-subtle text-danger flex-shrink-0">
                                <iconify-icon icon="solar:document-text-bold-duotone" class="fs-5"></iconify-icon>
                            </span>
                            <div class="text-truncate">
                                <div class="fw-semibold text-dark text-truncate">{{ $doc->original_name ?? 'Dokumen Lampiran.pdf' }}</div>
                                <small class="text-muted">Dokumen PDF &bull; {{ number_format(($doc->file_size ?? 0) / 1024, 0) }} KB</small>
                            </div>
                        </div>
                        <span class="badge bg-primary-subtle text-primary ms-2 flex-shrink-0">Buka PDF</span>
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Bar Reaksi Positif + Counter Komentar --}}
        <div class="pt-2 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex flex-wrap align-items-center gap-1">
                @foreach($reactionsCatalog as $rKey => $rMeta)
                    @php
                        $rCount = (int) ($reactionCounts[$rKey] ?? 0);
                        $isActive = $myReaction === $rKey;
                    @endphp
                    <button type="button"
                        class="btn btn-sm rounded-pill px-2 py-1 btn-react-post {{ $isActive ? 'btn-primary text-white' : 'btn-light text-body border' }}"
                        data-post-id="{{ $post->id }}"
                        data-reaction="{{ $rKey }}"
                        title="{{ $rMeta['label'] }}">
                        <span>{{ $rMeta['emoji'] }}</span>
                        <span class="ms-1 small fw-semibold reaction-label d-none d-sm-inline">{{ $rMeta['label'] }}</span>
                        <span class="ms-1 badge rounded-pill {{ $isActive ? 'bg-white text-primary' : 'bg-secondary-subtle text-dark' }} reaction-count">{{ $rCount }}</span>
                    </button>
                @endforeach
            </div>

            <button type="button"
                class="btn btn-sm btn-light border rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1"
                data-bs-toggle="collapse"
                data-bs-target="#comments-box-{{ $post->id }}">
                <iconify-icon icon="solar:chat-round-dots-line-duotone" class="fs-4 text-primary"></iconify-icon>
                <span class="small fw-semibold"><span class="comments-count-num">{{ $post->comments->count() }}</span> Komentar</span>
            </button>
        </div>

        {{-- Kolom Komentar --}}
        <div class="collapse mt-3 {{ $isHighlighted ? 'show' : '' }}" id="comments-box-{{ $post->id }}">
            <div class="p-3 rounded-3 bg-light-subtle border">
                <div class="comments-list d-flex flex-column gap-2 mb-3" id="comments-list-{{ $post->id }}">
                    @forelse($post->comments as $comment)
                        @php
                            $cUser = $comment->user;
                            $cAvatar = $cUser?->avatar ?: ('https://ui-avatars.com/api/?name=' . urlencode($cUser?->name ?? 'U') . '&background=4f46e5&color=fff');
                            $canDelComment = (int) $comment->user_id === (int) auth()->id()
                                || (int) $post->user_id === (int) auth()->id()
                                || \App\Services\ActivityFeed\ActivityFeedService::isSuperAdmin(auth()->user());
                        @endphp
                        <div class="d-flex align-items-start gap-2 bg-white p-2 rounded-3 border comment-item" id="comment-item-{{ $comment->id }}">
                            <img src="{{ $cAvatar }}" alt="{{ $cUser?->name }}" class="rounded-circle flex-shrink-0" width="30" height="30" style="object-fit: cover;">
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <span class="fw-semibold small text-dark">{{ $cUser?->name ?? 'Pengguna' }}</span>
                                    <div class="d-flex align-items-center gap-2">
                                        <small class="text-muted" style="font-size: 0.72rem;">{{ $comment->created_at->diffForHumans() }}</small>
                                        @if($canDelComment)
                                            <button type="button" class="btn btn-link btn-sm p-0 text-danger btn-delete-comment" data-comment-id="{{ $comment->id }}" data-post-id="{{ $post->id }}" title="Hapus komentar">
                                                <iconify-icon icon="solar:trash-bin-2-line-duotone" class="fs-4"></iconify-icon>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                <div class="small text-body mt-1">{{ $comment->comment }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted small py-1 no-comment-placeholder">Belum ada komentar. Jadilah yang pertama memberi tanggapan!</div>
                    @endforelse
                </div>

                <form class="form-add-comment d-flex gap-2" data-post-id="{{ $post->id }}">
                    <input type="text" name="comment" class="form-control form-control-sm rounded-pill px-3" placeholder="Tulis komentar singkat atau apresiasi..." required maxlength="1000">
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold flex-shrink-0">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</div>
