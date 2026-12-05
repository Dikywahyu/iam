<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapGaji extends Model
{
    use HasFactory;

    protected $table = 'rekap_gaji';

    protected $fillable = [
        'periode_gaji_id',
        'karyawan_id',
        'gaji_pokok',
        'total_tunjangan',
        'total_potongan',
        'total_pajak',
        'gaji_bersih',
        'status_pembayaran',
    ];

    protected $casts = [
        'gaji_pokok' => 'decimal:2',
        'total_tunjangan' => 'decimal:2',
        'total_potongan' => 'decimal:2',
        'total_pajak' => 'decimal:2',
        'gaji_bersih' => 'decimal:2',
    ];

    public function periodeGaji()
    {
        return $this->belongsTo(PeriodeGaji::class, 'periode_gaji_id');
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }

    public function detailGajiPeriodes()
    {
        return $this->hasMany(DetailGajiPeriode::class, 'rekap_gaji_id');
    }
    
    public function detailGajiPeriode()
    {
        return $this->hasMany(DetailGajiPeriode::class, 'rekap_gaji_id');
    }
}