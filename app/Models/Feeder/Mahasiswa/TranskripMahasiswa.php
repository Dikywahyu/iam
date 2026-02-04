<?php

namespace App\Models\Feeder\Mahasiswa;

use Illuminate\Database\Eloquent\Model;

class TranskripMahasiswa extends Model
{
    //
    protected $table = 'transkrip_mahasiswas';
    protected $guarded = [];

    /**
     * Relasi ke profil Induk Mahasiswa
     */
    public function mahasiswa()
    {
        return $this->belongsTo(\App\Models\Feeder\Mahasiswa::class, 'id_registrasi_mahasiswa', 'id_registrasi_mahasiswa');
    }

    /**
     * Relasi ke Kelas Kuliah (Jika nilai berasal dari kelas reguler)
     */
    public function kelas()
    {
        return $this->belongsTo(\App\Models\Feeder\Kelas\KelasKuliah::class, 'id_kelas_kuliah', 'id_kelas_kuliah');
    }
}
