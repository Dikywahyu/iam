<?php

namespace App\Models\Rektor;

use App\Models\Kepegawaian\UnitKerja;
use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RectorProgram extends Model
{
    use SoftDeletes, Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'custom_fields' => 'array',
        'is_active'     => 'boolean',
    ];

    public function renstraPeriod()
    {
        return $this->belongsTo(RenstraPeriod::class, 'renstra_period_id');
    }

    public function strategicPillar()
    {
        return $this->belongsTo(StrategicPillar::class, 'strategic_pillar_id');
    }

    public function leadUnitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'lead_unit_kerja_id');
    }

    public function priority()
    {
        return $this->belongsTo(MasterReference::class, 'priority_id');
    }

    public function unitTargets()
    {
        return $this->hasMany(ProgramUnitTarget::class, 'rector_program_id');
    }
}