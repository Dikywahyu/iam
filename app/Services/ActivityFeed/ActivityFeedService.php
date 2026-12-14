<?php

namespace App\Services\ActivityFeed;

use App\Models\ActivityFeed\ActivityPost;
use App\Models\ActivityFeed\ActivityPostReaction;
use App\Models\Kepegawaian\UnitKerja;
use App\Models\User;
use App\Notifications\ActivityInteractionNotification;
use App\Notifications\ActivityMentionNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ActivityFeedService
{
    public const REACTIONS = [
        'clap' => ['emoji' => '👏', 'label' => 'Apresiasi'],
        'fire' => ['emoji' => '🔥', 'label' => 'Produktif'],
        'bulb' => ['emoji' => '💡', 'label' => 'Inspiratif'],
        'like' => ['emoji' => '👍', 'label' => 'Suka'],
        'love' => ['emoji' => '❤️', 'label' => 'Love'],
    ];

    public const SUGGESTED_HASHTAGS = [
        'Tridharma',
        'Pengajaran',
        'Penelitian',
        'PelayananAkademik',
        'Administrasi',
        'Rapat',
    ];

    public static function hasAnyRoleLower(?User $user, array $roles): bool
    {
        if (!$user) {
            return false;
        }

        $targets = array_map(fn ($r) => strtolower(trim((string) $r)), $roles);

        return $user->getRoleNames()
            ->contains(fn ($r) => in_array(strtolower(trim((string) $r)), $targets, true));
    }

    public static function isSuperAdmin(?User $user): bool
    {
        return self::hasAnyRoleLower($user, ['super admin', 'super-admin']);
    }

    public static function canAccessExecutiveDashboard(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        if (self::hasAnyRoleLower($user, ['super admin', 'super-admin', 'rektor', 'kepegawaian', 'dekan'])) {
            return true;
        }

        return $user->unitKerjaYangDipegang()->exists();
    }

    public static function isRektorOrKepegawaian(?User $user): bool
    {
        return self::hasAnyRoleLower($user, ['super admin', 'super-admin', 'rektor', 'kepegawaian']);
    }

    public static function canViewLeadershipPosts(?User $user): bool
    {
        return self::hasAnyRoleLower($user, ['super admin', 'super-admin', 'rektor', 'dekan', 'kepegawaian']);
    }

    public static function getUserUnitId(?User $user): ?int
    {
        if (!$user) {
            return null;
        }

        $unitId = $user->karyawan?->unit_kerja_id;
        if ($unitId) {
            return (int) $unitId;
        }

        $managedFirst = $user->unitKerjaYangDipegang()->value('unit_kerjas.id');
        return $managedFirst ? (int) $managedFirst : null;
    }

    public static function getManagedUnitIds(?User $user): array
    {
        if (!$user) {
            return [];
        }

        return $user->unitKerjaYangDipegang()
            ->pluck('unit_kerjas.id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public static function applyVisibilityScope(Builder $query, User $user): Builder
    {
        if (self::canViewLeadershipPosts($user)) {
            return $query;
        }

        $userUnitId = self::getUserUnitId($user);
        $managedUnitIds = self::getManagedUnitIds($user);
        $allowedUnitIds = array_values(array_unique(array_filter(array_merge(
            $userUnitId ? [$userUnitId] : [],
            $managedUnitIds
        ))));

        return $query->where(function (Builder $q) use ($user, $allowedUnitIds) {
            $q->where('visibility', 'public')
                ->orWhere('user_id', $user->id)
                ->orWhere(function (Builder $unitQ) use ($user, $allowedUnitIds) {
                    $unitQ->where('visibility', 'unit')
                        ->where(function (Builder $inner) use ($user, $allowedUnitIds) {
                            if (!empty($allowedUnitIds)) {
                                $inner->whereIn('unit_kerja_id', $allowedUnitIds)
                                    ->orWhereHas('mentions', fn ($mq) => $mq->where('mentioned_user_id', $user->id));
                            } else {
                                $inner->whereHas('mentions', fn ($mq) => $mq->where('mentioned_user_id', $user->id));
                            }
                        });
                });
        });
    }

    public static function canViewPost(ActivityPost $post, User $user): bool
    {
        if ((int) $post->user_id === (int) $user->id || self::canViewLeadershipPosts($user)) {
            return true;
        }

        if ($post->visibility === 'public') {
            return true;
        }

        if ($post->visibility === 'unit') {
            $userUnitId = self::getUserUnitId($user);
            $managedUnitIds = self::getManagedUnitIds($user);
            $allowedUnitIds = array_filter(array_merge($userUnitId ? [$userUnitId] : [], $managedUnitIds));

            if ($post->unit_kerja_id && in_array((int) $post->unit_kerja_id, $allowedUnitIds, true)) {
                return true;
            }

            return $post->mentions()->where('mentioned_user_id', $user->id)->exists();
        }

        return false;
    }

    public static function extractHashtags(string $content): array
    {
        preg_match_all('/#([A-Za-z0-9_]+)/u', $content, $matches);
        if (empty($matches[1])) {
            return [];
        }

        return collect($matches[1])
            ->map(fn ($tag) => trim((string) $tag))
            ->filter()
            ->unique(fn ($tag) => strtolower($tag))
            ->values()
            ->all();
    }

    public static function resolveMentionedUserIds(string $content, array $explicitUserIds = []): array
    {
        $ids = collect($explicitUserIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->values();

        // Tangkap juga @Nama jika user mengetik manual tanpa memilih dropdown
        if (preg_match_all('/@([A-Za-z0-9_.\- ]{2,40})/u', $content, $matches)) {
            foreach ($matches[1] as $rawToken) {
                $token = trim($rawToken);
                if ($token === '') {
                    continue;
                }
                $matched = User::where('name', 'like', $token . '%')
                    ->limit(3)
                    ->pluck('id');
                $ids = $ids->merge($matched);
            }
        }

        return $ids->unique()->values()->all();
    }

    public static function notifyMentionedUsers(ActivityPost $post, User $author, array $mentionedIds): void
    {
        $targets = collect($mentionedIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0 && $id !== (int) $author->id)
            ->unique()
            ->values();

        if ($targets->isEmpty()) {
            return;
        }

        $users = User::whereIn('id', $targets)->get();
        $excerpt = Str::limit(trim(strip_tags($post->content)), 110);
        $url = route('activity_feed.index', ['post' => $post->id]);
        $avatar = $author->avatar ?: ('https://ui-avatars.com/api/?name=' . urlencode($author->name) . '&background=4f46e5&color=fff');

        foreach ($users as $targetUser) {
            $targetUser->notify(new ActivityMentionNotification([
                'title'       => 'Anda di-mention pada Campus Activity Feed',
                'message'     => "{$author->name} menyebut Anda dalam aktivitas: \"{$excerpt}\"",
                'url'         => $url,
                'image'       => $avatar,
                'type'        => 'info',
                'user_name'   => $author->name,
                'author_name' => $author->name,
                'post_id'     => $post->id,
                'excerpt'     => $excerpt,
            ]));
        }
    }

    public static function notifyPostInteraction(ActivityPost $post, User $actor, string $interactionType, string $detailText): void
    {
        if ((int) $post->user_id === (int) $actor->id) {
            return;
        }

        $owner = $post->author ?: User::find($post->user_id);
        if (!$owner) {
            return;
        }

        $url = route('activity_feed.index', ['post' => $post->id]);
        $avatar = $actor->avatar ?: ('https://ui-avatars.com/api/?name=' . urlencode($actor->name) . '&background=4f46e5&color=fff');
        $postExcerpt = Str::limit(trim(strip_tags($post->content)), 80);

        if ($interactionType === 'comment') {
            $title = 'Komentar Baru di Postingan Anda';
            $commentExcerpt = Str::limit(trim(strip_tags($detailText)), 90);
            $message = "{$actor->name} mengomentari postingan Anda: \"{$commentExcerpt}\"";
        } else {
            $title = 'Reaksi Baru di Postingan Anda';
            $message = "{$actor->name} memberikan reaksi {$detailText} pada postingan Anda: \"{$postExcerpt}\"";
        }

        $owner->notify(new ActivityInteractionNotification([
            'title'       => $title,
            'message'     => $message,
            'url'         => $url,
            'image'       => $avatar,
            'type'        => 'info',
            'user_name'   => $actor->name,
            'author_name' => $actor->name,
            'post_id'     => $post->id,
            'excerpt'     => $postExcerpt,
        ]));
    }

    public static function getPersonalMonthlyStats(User $user): array
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $postsMonth = ActivityPost::where('user_id', $user->id)
            ->whereBetween('activity_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->orderBy('activity_date', 'desc')
            ->get(['id', 'activity_date', 'created_at']);

        $activeDates = $postsMonth
            ->map(fn ($p) => ($p->activity_date ?? $p->created_at)->format('Y-m-d'))
            ->unique()
            ->values();

        // Hitung streak hari aktif berturut-turut hingga hari ini atau kemarin
        $allUserDates = ActivityPost::where('user_id', $user->id)
            ->orderByDesc('activity_date')
            ->limit(90)
            ->get(['activity_date', 'created_at'])
            ->map(fn ($p) => ($p->activity_date ?? $p->created_at)->format('Y-m-d'))
            ->unique()
            ->flip();

        $streak = 0;
        $cursor = Carbon::today();
        if (!$allUserDates->has($cursor->toDateString())) {
            $cursor = Carbon::yesterday();
        }
        while ($allUserDates->has($cursor->toDateString())) {
            $streak++;
            $cursor->subDay();
        }

        $reactionsReceived = ActivityPostReaction::whereHas('post', fn ($q) => $q->where('user_id', $user->id))->count();
        $collaborationsCount = ActivityPost::whereHas('mentions', fn ($q) => $q->where('mentioned_user_id', $user->id))->count();

        return [
            'total_posts_month'    => $postsMonth->count(),
            'active_days_month'    => $activeDates->count(),
            'streak_days'          => $streak,
            'reactions_received'   => $reactionsReceived,
            'collaborations_count' => $collaborationsCount,
        ];
    }

    public static function getTrendingHashtags(User $user, int $limit = 8): Collection
    {
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY)->toDateString();

        $query = ActivityPost::query()->where('created_at', '>=', $startOfWeek);
        self::applyVisibilityScope($query, $user);

        $counts = [];
        foreach ($query->pluck('hashtags') as $tags) {
            if (!is_array($tags)) {
                continue;
            }
            foreach ($tags as $tag) {
                $clean = trim((string) $tag);
                if ($clean === '') {
                    continue;
                }
                $key = strtolower($clean);
                if (!isset($counts[$key])) {
                    $counts[$key] = ['tag' => $clean, 'count' => 0];
                }
                $counts[$key]['count']++;
            }
        }

        return collect($counts)
            ->sortByDesc('count')
            ->take($limit)
            ->values();
    }

    public static function getMostActiveEmployees(int $limit = 5): Collection
    {
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();

        return ActivityPost::query()
            ->selectRaw('user_id, COUNT(*) as total_posts')
            ->where('created_at', '>=', $startOfMonth)
            ->groupBy('user_id')
            ->orderByDesc('total_posts')
            ->with(['author.karyawan.unitKerja', 'author.roles'])
            ->limit($limit)
            ->get()
            ->filter(fn ($row) => $row->author !== null);
    }

    public static function getDashboardMentionData(?User $user): array
    {
        if (!$user || !Schema::hasTable('notifications')) {
            return ['unread_count' => 0, 'items' => collect()];
        }

        try {
            $query = $user->unreadNotifications()
                ->where('type', ActivityMentionNotification::class)
                ->latest();

            return [
                'unread_count' => (clone $query)->count(),
                'items'        => $query->limit(5)->get(),
            ];
        } catch (\Throwable $e) {
            return ['unread_count' => 0, 'items' => collect()];
        }
    }
}
