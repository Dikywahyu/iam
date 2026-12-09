<?php

namespace App\Models\ActivityFeed;

use App\Models\Kepegawaian\UnitKerja;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivityPost extends Model
{
    use HasFactory;

    protected $table = 'activity_posts';

    protected $fillable = [
        'user_id',
        'unit_kerja_id',
        'content',
        'hashtags',
        'visibility',
        'activity_date',
        'is_edited',
    ];

    protected $casts = [
        'hashtags' => 'array',
        'activity_date' => 'date',
        'is_edited' => 'boolean',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ActivityPostAttachment::class, 'post_id')->orderBy('sort_order');
    }

    public function mentions(): HasMany
    {
        return $this->hasMany(ActivityPostMention::class, 'post_id');
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(ActivityPostReaction::class, 'post_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ActivityPostComment::class, 'post_id')->orderBy('created_at', 'asc');
    }
}
