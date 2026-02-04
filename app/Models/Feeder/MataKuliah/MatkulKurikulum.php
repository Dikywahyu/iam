<?php

namespace App\Models\Feeder\MataKuliah;

use Illuminate\Database\Eloquent\Model;

class MatkulKurikulum extends Model
{
    //
    protected $table = 'matkul_kurikulums';
    protected $guarded = [];

    /**
     * Relasi ke profil Mata Kuliah Induk
     */
    public function mata_kuliah()
    {
        return $this->belongsTo(ListMataKuliah::class, 'id_matkul', 'id_matkul');
    }

    /**
     * Relasi ke Program Studi
     */
    public function prodi()
    {
        return $this->belongsTo(\App\Models\Feeder\Prodi::class, 'id_prodi', 'id_prodi');
    }
}
