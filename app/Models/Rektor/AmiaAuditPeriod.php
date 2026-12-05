<?php

namespace App\Models\Rektor;

use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AmiaAuditPeriod extends Model
{
    use SoftDeletes, Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'audit_start_date' => 'date',
        'audit_end_date'   => 'date',
        'rtm_date'         => 'date',
        'is_active'        => 'boolean',
    ];

    public function renstraPeriod()
    {
        return $this->belongsTo(RenstraPeriod::class, 'renstra_period_id');
    }

    public function auditorAssignments()
    {
        return $this->hasMany(AmiaAuditorAssignment::class, 'amia_audit_period_id');
    }

    public function findings()
    {
        return $this->hasMany(AmiaFinding::class, 'amia_audit_period_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}