<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomponenGaji extends Model
{
    use HasFactory;

    protected $table = 'komponen_gaji';

    protected $fillable = [
        'nama',
        'type',
        'is_taxable',
        'calculation_type',
        'kode',
        'formula',
    ];

    protected $casts = [
        'is_taxable' => 'boolean',
        'formula' => 'array', // Otomatis cast JSON formula ke array PHP
    ];

    public function gajiKaryawanPeriodes()
    {
        return $this->hasMany(GajiKaryawanPeriode::class, 'komponen_gaji_id');
    }

    public function detailGajiPeriodes()
    {
        return $this->hasMany(DetailGajiPeriode::class, 'komponen_gaji_id');
    }
}