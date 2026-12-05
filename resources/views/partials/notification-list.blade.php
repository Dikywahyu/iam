@forelse(auth()->user()->unreadNotifications as $notification)
@php
    $imgUrl = $notification->data['image'] ?? 'dist/assets/images/profile/user-1.jpg';
    if (!filter_var($imgUrl, FILTER_VALIDATE_URL)) {
        $imgUrl = asset($imgUrl);
    }
    $notifType = $notification->data['type'] ?? 'info';
@endphp
<a href="{{ $notification->data['url'] ?? '#' }}" class="py-6 px-7 d-flex align-items-start dropdown-item border-bottom">
    <span class="me-3 flex-shrink-0">
        <img src="{{ $imgUrl }}" alt="user" class="rounded-circle" width="44" height="44" style="object-fit: cover;" />
    </span>
    <div class="w-100">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
            <h6 class="mb-0 fw-semibold lh-base">{{ $notification->data['title'] ?? 'Notifikasi' }}</h6>
            <span class="badge bg-{{ $notifType }}-subtle text-{{ $notifType }} fs-1 text-capitalize">{{ $notifType }}</span>
        </div>
        <span class="fs-2 d-block text-body-secondary text-wrap">{{ $notification->data['message'] ?? '-' }}</span>
        <small class="text-muted fs-1">{{ $notification->created_at->diffForHumans() }}</small>
    </div>
</a>
@empty
<div class="py-6 px-7 text-center">
    <p class="mb-0 fs-2">Tidak ada notifikasi baru</p>
</div>
@endforelse
