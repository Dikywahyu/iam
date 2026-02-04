<?php

namespace App\Models\Feeder\Mahasiswa;

use Illuminate\Database\Eloquent\Model;

class ListMahasiswaLulusDO extends Model
{
    //
    protected $table = 'list_mahasiswa_lulus_d_o_s';
    protected $guarded = [];

    /**
     * Relasi balik ke profil Induk Mahasiswa
     */
    public function mahasiswa()
    {
        return $this->belongsTo(\App\Models\Feeder\Mahasiswa::class, 'id_registrasi_mahasiswa', 'id_registrasi_mahasiswa');
    }
}
