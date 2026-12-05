<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodeGaji extends Model
{
    use HasFactory;

    protected $table = 'periode_gaji';

    protected $fillable = [
        'nama',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function gajiKaryawanPeriodes()
    {
        return $this->hasMany(GajiKaryawanPeriode::class, 'periode_gaji_id');
    }

    public function rekapGajis()
    {
        return $this->hasMany(RekapGaji::class, 'periode_gaji_id');
    }
}