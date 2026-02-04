<?php

namespace App\Models\Feeder\Kelas;

use Illuminate\Database\Eloquent\Model;

class PesertaKelaskuliah extends Model
{
    //
    protected $table = 'peserta_kelas_kuliahs';
    protected $guarded = [];

    // Relasi balik ke Kelas
    public function kelas()
    {
        return $this->belongsTo(KelasKuliah::class, 'id_kelas_kuliah', 'id_kelas_kuliah');
    }
}
