<?php

namespace App\Models\Rektor;

use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;

class ExternalDataMapping extends Model
{
    use Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'last_synced_at' => 'datetime',
        'is_active'      => 'boolean',
    ];

    public function strategicPillar()
    {
        return $this->belongsTo(StrategicPillar::class, 'strategic_pillar_id');
    }
}