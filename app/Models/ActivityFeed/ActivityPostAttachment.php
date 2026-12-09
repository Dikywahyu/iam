<?php

namespace App\Models\ActivityFeed;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityPostAttachment extends Model
{
    use HasFactory;

    protected $table = 'activity_post_attachments';

    protected $fillable = [
        'post_id',
        'file_type',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'sort_order',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(ActivityPost::class, 'post_id');
    }
}
