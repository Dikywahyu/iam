<?php

namespace App\Models\Gaji;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class PayrollPeriod extends Model
{
    //
    use HasFactory, HasHashid;
    protected $appends = ['hashid'];
    protected $table = 'gaji_payroll_periods';

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'is_closed'
    ];

    // Relasi: Satu periode memiliki banyak riwayat penggajian
    public function histories()
    {
        return $this->hasMany(PayrollHistory::class, 'period_id');
    }
}
