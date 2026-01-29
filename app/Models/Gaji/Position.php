<?php

namespace App\Models\Gaji;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Position extends Model
{
    //
    use HasFactory, HasHashid;
    protected $appends = ['hashid'];
    protected $table = 'gaji_positions';

    protected $fillable = ['name', 'level'];

    // Relasi: Satu jabatan memiliki banyak karyawan
    public function employees()
    {
        return $this->hasMany(Employee::class, 'position_id');
    }
}
