<?php

namespace App\Models\Rektor;

use App\Models\User;
use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ObeOutcomeAssessment extends Model
{
    use SoftDeletes, Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'achieved_score'             => 'decimal:2',
        'passing_student_percentage' => 'decimal:2',
    ];

    public function programOutcome()
    {
        return $this->belongsTo(ObeProgramOutcome::class, 'obe_program_outcome_id');
    }

    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}