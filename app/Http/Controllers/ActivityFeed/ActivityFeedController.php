<?php

namespace App\Http\Controllers\ActivityFeed;

use App\Http\Controllers\Controller;
use App\Models\ActivityFeed\ActivityPost;
use App\Models\ActivityFeed\ActivityPostAttachment;
use App\Models\ActivityFeed\ActivityPostComment;
use App\Models\ActivityFeed\ActivityPostMention;
use App\Models\ActivityFeed\ActivityPostReaction;
use App\Models\Kepegawaian\UnitKerja;
use App\Models\User;
use App\Notifications\ActivityInteractionNotification;
use App\Notifications\ActivityMentionNotification;
use App\Services\ActivityFeed\ActivityFeedService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ActivityFeedController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $activeTab = $request->input('tab', 'feed');
        $roleFilter = trim((string) $request->input('role', ''));
        $unitFilter = $request->integer('unit_id') ?: null;
        $tagFilter = ltrim(trim((string) $request->input('tag', '')), '#');
        $search = trim((string) $request->input('q', ''));
        $highlightPostId = $request->integer('post') ?: null;

        // Jika membuka langsung dari notifikasi mention/interaksi (?post=ID), tandai notifikasi terkait sudah dibaca
        if ($highlightPostId) {
            $user->unreadNotifications()
                ->whereIn('type', [ActivityMentionNotification::class, ActivityInteractionNotification::class])
                ->get()
                ->filter(fn ($n) => (int) ($n->data['post_id'] ?? 0) === $highlightPostId)
                ->each->markAsRead();
        }

        $query = ActivityPost::with([
            'author.roles',
            'author.karyawan.unitKerja',
            'unitKerja',
            'attachments',
            'mentions.mentionedUser',
            'reactions',
            'comments.user',
        ]);

        ActivityFeedService::applyVisibilityScope($query, $user);

        if ($highlightPostId) {
            $query->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [$highlightPostId]);
        }

        if ($activeTab === 'mine') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereHas('mentions', fn ($mq) => $mq->where('mentioned_user_id', $user->id));
            });
        } elseif ($activeTab === 'unit') {
            $managedUnitIds = ActivityFeedService::getManagedUnitIds($user);
            $userUnitId = ActivityFeedService::getUserUnitId($user);
            $targetUnits = !empty($managedUnitIds) ? $managedUnitIds : ($userUnitId ? [$userUnitId] : []);
            if (!empty($targetUnits)) {
                $query->whereIn('unit_kerja_id', $targetUnits);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($roleFilter !== '') {
            $query->whereHas('author.roles', fn ($rq) => $rq->where('name', 'like', $roleFilter));
        }

        if ($unitFilter) {
            $query->where('unit_kerja_id', $unitFilter);
        }

        if ($tagFilter !== '') {
            $query->where('content', 'like', '%#' . $tagFilter . '%');
        }

        if ($search !== '') {
            $query->where(function ($sq) use ($search) {
                $sq->where('content', 'like', '%' . $search . '%')
                    ->orWhereHas('author', fn ($aq) => $aq->where('name', 'like', '%' . $search . '%'));
            });
        }

        $posts = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        $stats = ActivityFeedService::getPersonalMonthlyStats($user);
        $trendingTags = ActivityFeedService::getTrendingHashtags($user, 8);
        $mostActive = ActivityFeedService::getMostActiveEmployees(5);
        $units = UnitKerja::orderBy('nama_unit')->get(['id', 'nama_unit', 'kode_unit']);
        $canExecutive = ActivityFeedService::canAccessExecutiveDashboard($user);
        $isUnitLeader = ActivityFeedService::hasAnyRoleLower($user, ['dekan', 'kajur', 'kaprodi', 'kadep'])
            || !empty(ActivityFeedService::getManagedUnitIds($user));
        $reactionsCatalog = ActivityFeedService::REACTIONS;
        $suggestedHashtags = ActivityFeedService::SUGGESTED_HASHTAGS;

        return view('activity_feed.index', compact(
            'posts',
            'stats',
            'trendingTags',
            'mostActive',
            'units',
            'canExecutive',
            'isUnitLeader',
            'reactionsCatalog',
            'suggestedHashtags',
            'activeTab',
            'roleFilter',
            'unitFilter',
            'tagFilter',
            'search',
            'highlightPostId'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'content'              => 'required|string|max:3000',
            'visibility'           => 'required|in:public,unit,leadership',
            'activity_date'        => 'nullable|date|before_or_equal:today',
            'images'               => 'nullable|array|max:4',
            'images.*'             => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'document'             => 'nullable|file|mimes:pdf|max:5120',
            'mentioned_user_ids'   => 'nullable|array',
            'mentioned_user_ids.*' => 'integer|exists:users,id',
        ], [
            'content.required'            => 'Tuliskan cerita atau progres aktivitas Anda terlebih dahulu.',
            'activity_date.before_or_equal' => 'Tanggal kegiatan tidak boleh melebihi hari ini.',
            'images.max'                  => 'Maksimal unggah 4 foto dalam satu postingan.',
            'document.mimes'              => 'Lampiran dokumen harus berupa file PDF.',
        ]);

        $unitId = ActivityFeedService::getUserUnitId($user);
        $hashtags = ActivityFeedService::extractHashtags($validated['content']);
        $mentionedIds = ActivityFeedService::resolveMentionedUserIds(
            $validated['content'],
            $validated['mentioned_user_ids'] ?? []
        );

        $post = DB::transaction(function () use ($user, $unitId, $validated, $hashtags, $mentionedIds, $request) {
            $post = ActivityPost::create([
                'user_id'       => $user->id,
                'unit_kerja_id' => $unitId,
                'content'       => trim($validated['content']),
                'hashtags'      => $hashtags,
                'visibility'    => $validated['visibility'],
                'activity_date' => $validated['activity_date'] ?? Carbon::today()->toDateString(),
            ]);

            $order = 0;
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $imageFile) {
                    $path = $imageFile->store('activity-feed/images', 'public');
                    ActivityPostAttachment::create([
                        'post_id'       => $post->id,
                        'file_type'     => 'image',
                        'file_path'     => $path,
                        'original_name' => $imageFile->getClientOriginalName(),
                        'mime_type'     => $imageFile->getClientMimeType(),
                        'file_size'     => $imageFile->getSize() ?: 0,
                        'sort_order'    => $order++,
                    ]);
                }
            }

            if ($request->hasFile('document')) {
                $docFile = $request->file('document');
                $path = $docFile->store('activity-feed/documents', 'public');
                ActivityPostAttachment::create([
                    'post_id'       => $post->id,
                    'file_type'     => 'document',
                    'file_path'     => $path,
                    'original_name' => $docFile->getClientOriginalName(),
                    'mime_type'     => $docFile->getClientMimeType(),
                    'file_size'     => $docFile->getSize() ?: 0,
                    'sort_order'    => $order++,
                ]);
            }

            foreach ($mentionedIds as $uid) {
                ActivityPostMention::firstOrCreate([
                    'post_id'           => $post->id,
                    'mentioned_user_id' => $uid,
                ]);
            }

            return $post;
        });

        ActivityFeedService::notifyMentionedUsers($post, $user, $mentionedIds);

        $post->load([
            'author.roles',
            'author.karyawan.unitKerja',
            'unitKerja',
            'attachments',
            'mentions.mentionedUser',
            'reactions',
            'comments.user',
        ]);

        if ($request->expectsJson()) {
            $html = view('activity_feed.partials.post-card', [
                'post'             => $post,
                'reactionsCatalog' => ActivityFeedService::REACTIONS,
                'highlightPostId'  => null,
            ])->render();

            return response()->json([
                'status'    => 'success',
                'message'   => 'Aktivitas berhasil dipublikasikan ke Campus Feed!',
                'post_html' => $html,
                'post_id'   => $post->id,
            ]);
        }

        return redirect()->route('activity_feed.index')->with('success', 'Aktivitas berhasil dipublikasikan!');
    }

    public function update(Request $request, ActivityPost $post)
    {
        $user = Auth::user();
        if ((int) $post->user_id !== (int) $user->id && !ActivityFeedService::isSuperAdmin($user)) {
            return response()->json(['status' => 'error', 'message' => 'Anda tidak berhak mengedit postingan ini.'], 403);
        }

        $validated = $request->validate([
            'content'                 => 'required|string|max:3000',
            'visibility'              => 'required|in:public,unit,leadership',
            'activity_date'           => 'nullable|date|before_or_equal:today',
            'remove_attachment_ids'   => 'nullable|array',
            'remove_attachment_ids.*' => 'integer',
            'images'                  => 'nullable|array|max:4',
            'images.*'                => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'document'                => 'nullable|file|mimes:pdf|max:5120',
            'mentioned_user_ids'      => 'nullable|array',
            'mentioned_user_ids.*'    => 'integer|exists:users,id',
        ], [
            'content.required'              => 'Narasi kegiatan wajib diisi.',
            'activity_date.before_or_equal' => 'Tanggal kegiatan tidak boleh melebihi hari ini.',
            'images.max'                    => 'Maksimal unggah 4 foto.',
            'document.mimes'                => 'Lampiran dokumen harus berupa file PDF.',
        ]);

        $removeIds = collect($validated['remove_attachment_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->values()
            ->all();

        $remainingImageCount = $post->attachments()
            ->where('file_type', 'image')
            ->when(!empty($removeIds), fn ($q) => $q->whereNotIn('id', $removeIds))
            ->count();

        $newImageCount = $request->hasFile('images') ? count($request->file('images')) : 0;
        if (($remainingImageCount + $newImageCount) > 4) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Total foto dalam satu postingan maksimal 4 foto. Hapus beberapa foto lama terlebih dahulu.',
            ], 422);
        }

        $hashtags = ActivityFeedService::extractHashtags($validated['content']);
        $mentionedIds = ActivityFeedService::resolveMentionedUserIds(
            $validated['content'],
            $validated['mentioned_user_ids'] ?? []
        );

        $existingMentionIds = $post->mentions()->pluck('mentioned_user_id')->map(fn ($id) => (int) $id)->all();
        $newlyAddedMentions = array_values(array_diff($mentionedIds, $existingMentionIds));

        DB::transaction(function () use ($post, $validated, $hashtags, $mentionedIds, $removeIds, $request) {
            // Tanggal posting (created_at) tidak diubah; hanya tanggal kegiatan (activity_date) yang dapat diperbarui
            $post->update([
                'content'       => trim($validated['content']),
                'visibility'    => $validated['visibility'],
                'activity_date' => $validated['activity_date'] ?? ($post->activity_date?->toDateString() ?? $post->created_at->toDateString()),
                'hashtags'      => $hashtags,
                'is_edited'     => true,
            ]);

            if (!empty($removeIds)) {
                $toRemove = $post->attachments()->whereIn('id', $removeIds)->get();
                foreach ($toRemove as $att) {
                    if ($att->file_path && Storage::disk('public')->exists($att->file_path)) {
                        Storage::disk('public')->delete($att->file_path);
                    }
                    $att->delete();
                }
            }

            $nextOrder = ((int) $post->attachments()->max('sort_order')) + 1;

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $imageFile) {
                    $path = $imageFile->store('activity-feed/images', 'public');
                    ActivityPostAttachment::create([
                        'post_id'       => $post->id,
                        'file_type'     => 'image',
                        'file_path'     => $path,
                        'original_name' => $imageFile->getClientOriginalName(),
                        'mime_type'     => $imageFile->getClientMimeType(),
                        'file_size'     => $imageFile->getSize() ?: 0,
                        'sort_order'    => $nextOrder++,
                    ]);
                }
            }

            if ($request->hasFile('document')) {
                // Ganti dokumen PDF lama jika ada
                $oldDocs = $post->attachments()->where('file_type', 'document')->get();
                foreach ($oldDocs as $oldDoc) {
                    if ($oldDoc->file_path && Storage::disk('public')->exists($oldDoc->file_path)) {
                        Storage::disk('public')->delete($oldDoc->file_path);
                    }
                    $oldDoc->delete();
                }

                $docFile = $request->file('document');
                $path = $docFile->store('activity-feed/documents', 'public');
                ActivityPostAttachment::create([
                    'post_id'       => $post->id,
                    'file_type'     => 'document',
                    'file_path'     => $path,
                    'original_name' => $docFile->getClientOriginalName(),
                    'mime_type'     => $docFile->getClientMimeType(),
                    'file_size'     => $docFile->getSize() ?: 0,
                    'sort_order'    => $nextOrder++,
                ]);
            }

            // Sinkronkan daftar mention
            $post->mentions()->whereNotIn('mentioned_user_id', $mentionedIds ?: [0])->delete();
            foreach ($mentionedIds as $uid) {
                ActivityPostMention::firstOrCreate([
                    'post_id'           => $post->id,
                    'mentioned_user_id' => $uid,
                ]);
            }
        });

        if (!empty($newlyAddedMentions)) {
            ActivityFeedService::notifyMentionedUsers($post, $user, $newlyAddedMentions);
        }

        $post->load([
            'author.roles',
            'author.karyawan.unitKerja',
            'unitKerja',
            'attachments',
            'mentions.mentionedUser',
            'reactions',
            'comments.user',
        ]);

        $html = view('activity_feed.partials.post-card', [
            'post'             => $post,
            'reactionsCatalog' => ActivityFeedService::REACTIONS,
            'highlightPostId'  => null,
        ])->render();

        return response()->json([
            'status'    => 'success',
            'message'   => 'Postingan beserta tagar, mention, dan lampiran berhasil diperbarui.',
            'post_html' => $html,
            'post_id'   => $post->id,
        ]);
    }

    public function destroy(ActivityPost $post)
    {
        $user = Auth::user();
        if ((int) $post->user_id !== (int) $user->id && !ActivityFeedService::isSuperAdmin($user)) {
            return response()->json(['status' => 'error', 'message' => 'Anda tidak berhak menghapus postingan ini.'], 403);
        }

        foreach ($post->attachments as $att) {
            if ($att->file_path && Storage::disk('public')->exists($att->file_path)) {
                Storage::disk('public')->delete($att->file_path);
            }
        }

        $post->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Postingan berhasil dihapus.',
        ]);
    }

    public function toggleReaction(Request $request, ActivityPost $post)
    {
        $user = Auth::user();
        if (!ActivityFeedService::canViewPost($post, $user)) {
            return response()->json(['status' => 'error', 'message' => 'Akses postingan ditolak.'], 403);
        }

        $validTypes = implode(',', array_keys(ActivityFeedService::REACTIONS));
        $validated = $request->validate([
            'reaction_type' => "required|in:{$validTypes}",
        ]);

        $existing = ActivityPostReaction::where('post_id', $post->id)
            ->where('user_id', $user->id)
            ->first();

        $userReaction = null;
        if ($existing && $existing->reaction_type === $validated['reaction_type']) {
            $existing->delete();
        } elseif ($existing) {
            $existing->update(['reaction_type' => $validated['reaction_type']]);
            $userReaction = $validated['reaction_type'];
        } else {
            ActivityPostReaction::create([
                'post_id'       => $post->id,
                'user_id'       => $user->id,
                'reaction_type' => $validated['reaction_type'],
            ]);
            $userReaction = $validated['reaction_type'];
        }

        $counts = ActivityPostReaction::where('post_id', $post->id)
            ->selectRaw('reaction_type, COUNT(*) as total')
            ->groupBy('reaction_type')
            ->pluck('total', 'reaction_type');

        if ($userReaction !== null) {
            $rMeta = ActivityFeedService::REACTIONS[$userReaction] ?? ['emoji' => '', 'label' => $userReaction];
            ActivityFeedService::notifyPostInteraction($post, $user, 'reaction', trim(($rMeta['emoji'] ?? '') . ' ' . ($rMeta['label'] ?? $userReaction)));
        }

        return response()->json([
            'status'        => 'success',
            'user_reaction' => $userReaction,
            'counts'        => $counts,
            'total'         => $counts->sum(),
        ]);
    }

    public function storeComment(Request $request, ActivityPost $post)
    {
        $user = Auth::user();
        if (!ActivityFeedService::canViewPost($post, $user)) {
            return response()->json(['status' => 'error', 'message' => 'Akses postingan ditolak.'], 403);
        }

        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment = ActivityPostComment::create([
            'post_id' => $post->id,
            'user_id' => $user->id,
            'comment' => trim($validated['comment']),
        ]);
        $comment->load('user');

        ActivityFeedService::notifyPostInteraction($post, $user, 'comment', $comment->comment);

        $avatar = $user->avatar ?: ('https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=4f46e5&color=fff');

        return response()->json([
            'status'         => 'success',
            'comments_count' => $post->comments()->count(),
            'comment'        => [
                'id'         => $comment->id,
                'user_name'  => $user->name,
                'avatar'     => $avatar,
                'comment'    => e($comment->comment),
                'time_human' => $comment->created_at->diffForHumans(),
                'can_delete' => true,
            ],
        ]);
    }

    public function destroyComment(ActivityPostComment $comment)
    {
        $user = Auth::user();
        $post = $comment->post;
        $canDelete = (int) $comment->user_id === (int) $user->id
            || ($post && (int) $post->user_id === (int) $user->id)
            || ActivityFeedService::isSuperAdmin($user);

        if (!$canDelete) {
            return response()->json(['status' => 'error', 'message' => 'Tidak diizinkan menghapus komentar ini.'], 403);
        }

        $postId = $comment->post_id;
        $comment->delete();

        return response()->json([
            'status'         => 'success',
            'comments_count' => ActivityPostComment::where('post_id', $postId)->count(),
        ]);
    }

    public function searchMentionUsers(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $currentId = Auth::id();

        $users = User::with(['roles', 'karyawan.unitKerja'])
            ->where('id', '!=', $currentId)
            ->when($q !== '', fn ($query) => $query->where('name', 'like', '%' . $q . '%'))
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(function (User $u) {
                return [
                    'id'     => $u->id,
                    'name'   => $u->name,
                    'role'   => $u->getRoleNames()->first() ?? 'Pegawai',
                    'unit'   => $u->karyawan?->unitKerja?->nama_unit ?? ($u->karyawan?->unit_kerja ?? '-'),
                    'avatar' => $u->avatar ?: ('https://ui-avatars.com/api/?name=' . urlencode($u->name) . '&background=4f46e5&color=fff'),
                ];
            });

        return response()->json(['users' => $users]);
    }

    public function markMentionNotificationsRead(Request $request)
    {
        $user = Auth::user();
        $notifId = $request->input('notification_id');

        $query = $user->unreadNotifications()
            ->where('type', ActivityMentionNotification::class);

        if ($notifId) {
            $query->where('id', $notifId);
        }

        $query->get()->each->markAsRead();

        return response()->json(['status' => 'success']);
    }

    public function executive(Request $request)
    {
        $user = Auth::user();
        if (!ActivityFeedService::canAccessExecutiveDashboard($user)) {
            abort(403, 'Halaman Dashboard Eksekutif hanya untuk Rektor, Dekan, Kepala Unit, Kepegawaian, atau Super Admin.');
        }

        $isCampusWide = ActivityFeedService::isRektorOrKepegawaian($user);
        $managedUnitIds = ActivityFeedService::getManagedUnitIds($user);

        $dateFrom = $request->input('date_from', Carbon::now()->subDays(29)->toDateString());
        $dateTo = $request->input('date_to', Carbon::now()->toDateString());
        $unitId = $request->integer('unit_id') ?: null;
        $employeeId = $request->integer('employee_id') ?: null;
        $hashtag = ltrim(trim((string) $request->input('hashtag', '')), '#');

        $query = ActivityPost::with(['author.roles', 'author.karyawan.unitKerja', 'unitKerja', 'reactions', 'comments', 'attachments'])
            ->whereBetween('activity_date', [$dateFrom, $dateTo]);

        if (!$isCampusWide && !empty($managedUnitIds)) {
            $query->whereIn('unit_kerja_id', $managedUnitIds);
        }

        if ($unitId) {
            $query->where('unit_kerja_id', $unitId);
        }
        if ($employeeId) {
            $query->where('user_id', $employeeId);
        }
        if ($hashtag !== '') {
            $query->where('content', 'like', '%#' . $hashtag . '%');
        }

        $allMatching = (clone $query)->orderByDesc('activity_date')->orderByDesc('created_at')->get();
        $posts = (clone $query)->orderByDesc('activity_date')->orderByDesc('created_at')->paginate(15)->withQueryString();

        // Grafik harian (14 hari terakhir dalam rentang)
        $dailyBuckets = [];
        $startChart = Carbon::parse($dateTo)->subDays(13);
        $endChart = Carbon::parse($dateTo);
        for ($d = $startChart->copy(); $d->lte($endChart); $d->addDay()) {
            $dailyBuckets[$d->toDateString()] = 0;
        }
        foreach ($allMatching as $p) {
            $key = ($p->activity_date ?? $p->created_at)->format('Y-m-d');
            if (isset($dailyBuckets[$key])) {
                $dailyBuckets[$key]++;
            }
        }

        $dailyLabels = collect(array_keys($dailyBuckets))
            ->map(fn ($d) => Carbon::parse($d)->translatedFormat('d M'))
            ->values();
        $dailySeries = array_values($dailyBuckets);

        // Grafik per Unit Kerja
        $unitGrouped = $allMatching
            ->groupBy(fn ($p) => $p->unitKerja?->nama_unit ?? ($p->author?->karyawan?->unit_kerja ?? 'Lintas Unit'))
            ->map(fn ($items) => $items->count())
            ->sortDesc()
            ->take(8);

        $unitLabels = $unitGrouped->keys()->values();
        $unitSeries = $unitGrouped->values();

        $units = UnitKerja::when(!$isCampusWide && !empty($managedUnitIds), fn ($q) => $q->whereIn('id', $managedUnitIds))
            ->orderBy('nama_unit')
            ->get(['id', 'nama_unit']);
        $employees = User::orderBy('name')->get(['id', 'name']);

        return view('activity_feed.executive', compact(
            'posts',
            'allMatching',
            'units',
            'employees',
            'dateFrom',
            'dateTo',
            'unitId',
            'employeeId',
            'hashtag',
            'dailyLabels',
            'dailySeries',
            'unitLabels',
            'unitSeries',
            'isCampusWide'
        ));
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        $scope = $request->input('scope', 'personal');
        $format = $request->input('format', 'pdf');
        $dateFrom = $request->input('date_from', Carbon::now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', Carbon::now()->toDateString());
        $unitId = $request->integer('unit_id') ?: null;
        $employeeId = $request->integer('employee_id') ?: null;
        $hashtag = ltrim(trim((string) $request->input('hashtag', '')), '#');

        if ($scope === 'executive' && !ActivityFeedService::canAccessExecutiveDashboard($user)) {
            abort(403);
        }

        $query = ActivityPost::with(['author.roles', 'unitKerja', 'mentions.mentionedUser', 'reactions', 'comments'])
            ->whereBetween('activity_date', [$dateFrom, $dateTo]);

        if ($scope === 'personal') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereHas('mentions', fn ($mq) => $mq->where('mentioned_user_id', $user->id));
            });
            $reportTitle = 'Rekap Aktivitas Harian Pegawai - ' . $user->name;
        } else {
            $isCampusWide = ActivityFeedService::isRektorOrKepegawaian($user);
            $managedUnitIds = ActivityFeedService::getManagedUnitIds($user);
            if (!$isCampusWide && !empty($managedUnitIds)) {
                $query->whereIn('unit_kerja_id', $managedUnitIds);
            }
            if ($unitId) {
                $query->where('unit_kerja_id', $unitId);
            }
            if ($employeeId) {
                $query->where('user_id', $employeeId);
            }
            if ($hashtag !== '') {
                $query->where('content', 'like', '%#' . $hashtag . '%');
            }
            $reportTitle = 'Rekap Aktivitas Pegawai Kampus (Eksekutif)';
        }

        $rows = $query->orderByDesc('activity_date')->orderByDesc('created_at')->get();

        if ($format === 'excel') {
            $filename = 'rekap-aktivitas-' . $scope . '-' . now()->format('Ymd_His') . '.xls';
            $html = view('activity_feed.export', compact('rows', 'reportTitle', 'dateFrom', 'dateTo', 'scope'))->render();

            return response($html, 200, [
                'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ]);
        }

        return view('activity_feed.export', [
            'rows'        => $rows,
            'reportTitle' => $reportTitle,
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
            'scope'       => $scope,
            'isPrint'     => true,
        ]);
    }
}
