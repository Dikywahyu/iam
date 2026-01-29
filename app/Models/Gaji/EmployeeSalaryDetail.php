<?php

namespace App\Models\Gaji;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class EmployeeSalaryDetail extends Model
{
    //
    use HasFactory, HasHashid;
    protected $appends = ['hashid'];
    // Menghubungkan ke tabel 'gaji_employee_salary_details'
    protected $table = 'gaji_employee_salary_details';

    protected $fillable = [
        'employee_id',
        'component_id',
        'amount',
        'effective_date',
    ];

    // Relasi: Detail gaji ini milik satu Karyawan
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    // Relasi: Detail gaji ini terhubung ke satu Komponen Gaji
    public function component()
    {
        return $this->belongsTo(SalaryComponent::class, 'component_id');
    }
}
