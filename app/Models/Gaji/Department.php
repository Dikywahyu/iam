<?php

namespace App\Models\Gaji;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Department extends Model
{
    //
    use HasFactory, HasHashid;
    protected $appends = ['hashid'];
    protected $table = 'gaji_departments';

    protected $fillable = ['name'];

    // Relasi: Satu departemen memiliki banyak karyawan
    public function employees()
    {
        return $this->hasMany(Employee::class, 'department_id');
    }
}
