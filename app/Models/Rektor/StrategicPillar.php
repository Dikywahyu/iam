<?php

namespace App\Models\Rektor;

use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StrategicPillar extends Model
{
    use SoftDeletes, Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function renstraPeriod()
    {
        return $this->belongsTo(RenstraPeriod::class, 'renstra_period_id');
    }

    public function parent()
    {
        return $this->belongsTo(StrategicPillar::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(StrategicPillar::class, 'parent_id')->orderBy('sort_order');
    }

    public function ikuCategory()
    {
        return $this->belongsTo(MasterReference::class, 'iku_category_id');
    }

    public function rectorPrograms()
    {
        return $this->hasMany(RectorProgram::class, 'strategic_pillar_id');
    }

    public function externalMappings()
    {
        return $this->hasMany(ExternalDataMapping::class, 'strategic_pillar_id');
    }
    
    public function amiaFindings()
    {
        return $this->hasMany(AmiaFinding::class, 'strategic_pillar_id');
    }
    
    public function obeProgramOutcomes()
    {
        return $this->hasMany(ObeProgramOutcome::class, 'strategic_pillar_id');
    }
}