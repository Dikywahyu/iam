<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GajiKaryawanPeriode extends Model
{
    use HasFactory;

    protected $table = 'gaji_karyawan_periode';

    protected $fillable = [
        'periode_gaji_id',
        'karyawan_id',
        'komponen_gaji_id',
        'nilai_variabel',
    ];

    protected $casts = [
        'nilai_variabel' => 'decimal:2',
    ];

    public function periodeGaji()
    {
        return $this->belongsTo(PeriodeGaji::class, 'periode_gaji_id');
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }

    public function komponenGaji()
    {
        return $this->belongsTo(KomponenGaji::class, 'komponen_gaji_id');
    }
}