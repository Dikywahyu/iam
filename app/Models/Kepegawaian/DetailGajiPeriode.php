<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailGajiPeriode extends Model
{
    use HasFactory;

    protected $table = 'detail_gaji_periode';

    protected $fillable = [
        'rekap_gaji_id',
        'komponen_gaji_id',
        'nominal',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
    ];

    public function rekapGaji()
    {
        return $this->belongsTo(RekapGaji::class, 'rekap_gaji_id');
    }

    public function komponenGaji()
    {
        return $this->belongsTo(KomponenGaji::class, 'komponen_gaji_id');
    }
}