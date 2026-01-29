<?php

namespace App\Models\Gaji;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class SalaryComponent extends Model
{
    //
    use HasFactory, HasHashid;
    protected $appends = ['hashid'];
    protected $table = 'gaji_salary_components';

    protected $fillable = [
        'name',
        'type',
        'is_taxable',
        'calculation_type',
        'formula',
        'variabel',
        'is_fixed'
    ];

    // Relasi: Satu komponen memiliki banyak detail gaji per individu
    public function employeeDetails()
    {
        return $this->hasMany(EmployeeSalaryDetail::class, 'component_id');
    }

    // Relasi: Satu komponen memiliki banyak riwayat perhitungan
    public function payrollHistory()
    {
        return $this->hasMany(PayrollComponentHistory::class, 'component_id');
    }
}
