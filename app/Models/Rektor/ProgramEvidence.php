<?php

namespace App\Models\Rektor;

use App\Models\User;
use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgramEvidence extends Model
{
    use SoftDeletes, Hashidable;

    protected $table = 'program_evidences';
    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    public function realization()
    {
        return $this->belongsTo(ProgramRealization::class, 'program_realization_id');
    }

    public function evidenceType()
    {
        return $this->belongsTo(MasterReference::class, 'evidence_type_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}