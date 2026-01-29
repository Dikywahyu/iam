<?php

namespace App\Models\Gaji;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Employee extends Model
{
    //
    use HasFactory, HasHashid;
    protected $appends = ['hashid']; // Menghubungkan ke tabel 'gaji_employees'
    protected $table = 'gaji_employees';

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'nik',
        'name',
        'email',
        'wa',
        'position_id',
        'department_id',
        'user_id',
        'is_active',
        'indn',
        'periode_gaji',
        'ket',
        'feeder_dosen_id',
    ];

    // Relasi: Karyawan memiliki satu Jabatan
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    // Relasi: Karyawan memiliki satu Departemen
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    // Relasi: Karyawan memiliki banyak detail gaji dasar (EmployeeSalaryDetail)
    public function salaryDetails()
    {
        return $this->hasMany(EmployeeSalaryDetail::class, 'employee_id');
    }

    public function bankDetail()
    {
        // Secara default, Laravel mencari foreign key 'employee_id' di tabel EmployeeBankDetail
        return $this->hasOne(EmployeeBankDetail::class, 'employee_id');
    }

    public function payrollInput()
    {
        // Secara default, Laravel mencari foreign key 'employee_id' di tabel EmployeeBankDetail
        return $this->hasMany(PayrollInput::class, 'employee_id');
    }

    public function salaryDetail()
    {
        // Secara default, Laravel mencari foreign key 'employee_id' di tabel EmployeeBankDetail
        return $this->hasMany(EmployeeSalaryDetail::class, 'employee_id');
    }

    public function user()
    {
        // Asumsi: Foreign Key-nya adalah 'user_id'
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function feederDosen()
    {
        return $this->belongsTo(\App\Models\Feeder\Dosen::class, 'feeder_dosen_id');
    }
}
