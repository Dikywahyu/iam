<?php

namespace App\Models\Rektor;

use App\Models\User;
use App\Models\Kepegawaian\UnitKerja;
use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AmiaFinding extends Model
{
    use SoftDeletes, Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'correction_deadline' => 'date',
        'closed_at'           => 'datetime',
        'custom_fields'       => 'array',
    ];

    public function auditPeriod()
    {
        return $this->belongsTo(AmiaAuditPeriod::class, 'amia_audit_period_id');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function strategicPillar()
    {
        return $this->belongsTo(StrategicPillar::class, 'strategic_pillar_id');
    }

    public function programUnitTarget()
    {
        return $this->belongsTo(ProgramUnitTarget::class, 'program_unit_target_id');
    }

    public function auditor()
    {
        return $this->belongsTo(User::class, 'auditor_user_id');
    }

    // Kategori Temuan: KS, OB, KTS_MINOR, KTS_MAYOR
    public function findingCategory()
    {
        return $this->belongsTo(MasterReference::class, 'finding_category_id');
    }

    // Status PTK: OPEN, IN_PROGRESS, VERIFIED, CLOSED
    public function ptkStatus()
    {
        return $this->belongsTo(MasterReference::class, 'ptk_status_id');
    }
}