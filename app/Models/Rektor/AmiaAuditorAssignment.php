<?php

namespace App\Models\Rektor;

use App\Models\User;
use App\Models\Kepegawaian\UnitKerja;
use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AmiaAuditorAssignment extends Model
{
    use SoftDeletes, Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'visit_date' => 'date',
    ];

    public function auditPeriod()
    {
        return $this->belongsTo(AmiaAuditPeriod::class, 'amia_audit_period_id');
    }

    // Unit kerja yang diaudit (Auditee)
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    // Dosen/Staf yang bertugas sebagai Auditor
    public function auditor()
    {
        return $this->belongsTo(User::class, 'auditor_user_id');
    }
}