<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsensiSyncState extends Model
{
    use HasFactory;

    protected $table = 'absensi_sync_states';

    protected $fillable = [
        'source_key',
        'endpoint_url',
        'last_api_id',
        'last_absensis_id',
        'last_batch_count',
        'last_status',
        'last_message',
        'last_synced_at',
    ];

    protected $casts = [
        'last_api_id' => 'integer',
        'last_batch_count' => 'integer',
        'last_synced_at' => 'datetime',
    ];
}
