<?php

namespace App\Models\Rektor;

use App\Models\User;
use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgramActionPlan extends Model
{
    use Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'start_date'            => 'date',
        'end_date'              => 'date',
        'budget_needed'         => 'decimal:2',
        'completion_percentage' => 'decimal:2',
    ];

    public function programUnitTarget()
    {
        return $this->belongsTo(ProgramUnitTarget::class, 'program_unit_target_id');
    }

    public function picUser()
    {
        return $this->belongsTo(User::class, 'pic_user_id');
    }

    public function status()
    {
        return $this->belongsTo(MasterReference::class, 'status_id');
    }

    public function realizations()
    {
        return $this->hasMany(ProgramRealization::class, 'action_plan_id');
    }
}