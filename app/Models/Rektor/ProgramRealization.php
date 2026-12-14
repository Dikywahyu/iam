<?php

namespace App\Models\Rektor;

use App\Models\User;
use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgramRealization extends Model
{
    use Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'achieved_value'  => 'decimal:2',
        'budget_absorbed' => 'decimal:2',
        'verified_at'     => 'datetime',
    ];

    public function programUnitTarget()
    {
        return $this->belongsTo(ProgramUnitTarget::class, 'program_unit_target_id');
    }

    public function actionPlan()
    {
        return $this->belongsTo(ProgramActionPlan::class, 'action_plan_id');
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function verificationStatus()
    {
        return $this->belongsTo(MasterReference::class, 'verification_status_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function evidences()
    {
        return $this->hasMany(ProgramEvidence::class, 'program_realization_id');
    }
}