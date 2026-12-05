<?php

namespace App\Models\Rektor;

use App\Models\User;
use App\Models\Kepegawaian\UnitKerja;
use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExecutiveDisposition extends Model
{
    use SoftDeletes, Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'deadline_date' => 'date',
        'is_resolved'   => 'boolean',
    ];

    public function programUnitTarget()
    {
        return $this->belongsTo(ProgramUnitTarget::class, 'program_unit_target_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipientUnitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'recipient_unit_kerja_id');
    }
}