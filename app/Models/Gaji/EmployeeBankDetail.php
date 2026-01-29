<?php

namespace App\Models\Gaji;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class EmployeeBankDetail extends Model
{
    //
    use HasFactory, HasHashid;
    protected $appends = ['hashid'];
    protected $table = 'gaji_employee_bank_details';

    protected $fillable = [
        'employee_id',
        'bank_name',
        'account_number',
        'account_name'
    ];

    // Relasi: Detail Bank milik satu Karyawan
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
