<?php

namespace App\Models\Gaji;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class PayrollComponentHistory extends Model
{
    //
    use HasFactory, HasHashid;
    protected $appends = ['hashid'];
    protected $table = 'gaji_payroll_component_history';

    protected $fillable = [
        'payroll_history_id',
        'component_id',
        'amount'
    ];

    // Relasi: Detail ini milik satu Riwayat Gaji
    public function payrollHistory()
    {
        return $this->belongsTo(PayrollHistory::class, 'payroll_history_id');
    }

    // Relasi: Detail ini terhubung ke satu Komponen Gaji
    public function component()
    {
        return $this->belongsTo(SalaryComponent::class, 'component_id');
    }
}
