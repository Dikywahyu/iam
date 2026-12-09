<?php

namespace App\Models\ActivityFeed;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityPostMention extends Model
{
    use HasFactory;

    protected $table = 'activity_post_mentions';

    protected $fillable = [
        'post_id',
        'mentioned_user_id',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(ActivityPost::class, 'post_id');
    }

    public function mentionedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentioned_user_id');
    }
}
