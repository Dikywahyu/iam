<?php

namespace App\Models\Rektor;

use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RenstraPeriod extends Model
{
    use SoftDeletes, Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function strategicPillars()
    {
        return $this->hasMany(StrategicPillar::class, 'renstra_period_id');
    }

    public function rectorPrograms()
    {
        return $this->hasMany(RectorProgram::class, 'renstra_period_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function amiaAuditPeriods()
    {
        return $this->hasMany(AmiaAuditPeriod::class, 'renstra_period_id');
    }
}