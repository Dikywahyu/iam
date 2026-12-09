<?php

namespace App\Models\ActivityFeed;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityPostReaction extends Model
{
    use HasFactory;

    protected $table = 'activity_post_reactions';

    protected $fillable = [
        'post_id',
        'user_id',
        'reaction_type',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(ActivityPost::class, 'post_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
