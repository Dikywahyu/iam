<?php

namespace App\Models\Rektor;

use App\Models\Kepegawaian\UnitKerja;
use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgramUnitTarget extends Model
{
    use SoftDeletes, Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'target_q1'         => 'decimal:2',
        'target_q2'         => 'decimal:2',
        'target_q3'         => 'decimal:2',
        'target_q4'         => 'decimal:2',
        'target_annual'     => 'decimal:2',
        'budget_allocated'  => 'decimal:2',
        'weight_percentage' => 'decimal:2',
        'custom_fields'     => 'array',
    ];

    public function rectorProgram()
    {
        return $this->belongsTo(RectorProgram::class, 'rector_program_id');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function measurementUnit()
    {
        return $this->belongsTo(MasterReference::class, 'measurement_unit_id');
    }

    public function status()
    {
        return $this->belongsTo(MasterReference::class, 'status_id');
    }

    public function actionPlans()
    {
        return $this->hasMany(ProgramActionPlan::class, 'program_unit_target_id');
    }

    public function realizations()
    {
        return $this->hasMany(ProgramRealization::class, 'program_unit_target_id');
    }

    public function dispositions()
    {
        return $this->hasMany(ExecutiveDisposition::class, 'program_unit_target_id');
    }
    
    public function amiaFindings()
    {
        return $this->hasMany(AmiaFinding::class, 'program_unit_target_id');
    }
}