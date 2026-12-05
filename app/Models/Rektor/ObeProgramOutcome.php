<?php

namespace App\Models\Rektor;

use App\Models\Kepegawaian\UnitKerja;
use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ObeProgramOutcome extends Model
{
    use SoftDeletes, Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'target_passing_score' => 'decimal:2',
        'is_active'            => 'boolean',
    ];

    // Unit Program Studi pemilik CPL
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function strategicPillar()
    {
        return $this->belongsTo(StrategicPillar::class, 'strategic_pillar_id');
    }

    // Domain CPL: Sikap, Pengetahuan, KU, KK
    public function domainCategory()
    {
        return $this->belongsTo(MasterReference::class, 'domain_category_id');
    }

    public function assessments()
    {
        return $this->hasMany(ObeOutcomeAssessment::class, 'obe_program_outcome_id');
    }
}