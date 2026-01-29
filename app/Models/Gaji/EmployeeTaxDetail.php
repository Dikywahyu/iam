<?php

namespace App\Models\Gaji;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class EmployeeTaxDetail extends Model
{

    use HasFactory, HasHashid;
    protected $appends = ['hashid'];
    protected $table = 'gaji_employee_tax_details';

    protected $fillable = [
        'employee_id',
        'npwp',
        'ptkp_status',
        'start_date'
    ];

    // Relasi: Detail Pajak milik satu Karyawan
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
