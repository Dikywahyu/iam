<?php

namespace App\Models\Feeder\Kelas;

use Illuminate\Database\Eloquent\Model;

class KomponenEvaluasiKelas extends Model
{
    //
    protected $table = 'komponen_evaluasi_kelas';
    protected $guarded = [];

    // Relasi balik ke Kelas
    public function kelas()
    {
        return $this->belongsTo(KelasKuliah::class, 'id_kelas_kuliah', 'id_kelas_kuliah');
    }
}
