<?php

namespace App\Models\Gaji;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class PayrollHistory extends Model
{
    //
    use HasFactory, HasHashid;
    protected $appends = ['hashid'];
    protected $table = 'gaji_payroll_history';

    protected $fillable = [
        'employee_id',
        'period_id',
        'status',
        'total_earnings',
        'total_deductions',
        'net_salary',
        'created_by',
        'updated_by'
    ];

    // Relasi: Riwayat milik satu Karyawan
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    // Relasi: Riwayat milik satu Periode
    public function period()
    {
        return $this->belongsTo(PayrollPeriod::class, 'period_id');
    }

    // Relasi: Riwayat memiliki banyak detail komponen
    public function componentDetails()
    {
        return $this->hasMany(PayrollComponentHistory::class, 'payroll_history_id');
    }

    // Relasi Audit
    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
}
