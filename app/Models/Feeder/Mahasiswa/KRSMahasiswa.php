<?php

namespace App\Models\Feeder\Mahasiswa;

use Illuminate\Database\Eloquent\Model;

class KRSMahasiswa extends Model
{
    //
    protected $table = 'k_r_s_mahasiswas';
    protected $guarded = [];

    /**
     * Relasi ke profil Induk Mahasiswa
     */
    public function mahasiswa()
    {
        return $this->belongsTo(\App\Models\Feeder\Mahasiswa::class, 'id_registrasi_mahasiswa', 'id_registrasi_mahasiswa');
    }

    /**
     * Relasi ke Kelas Kuliah
     */
    public function kelas()
    {
        return $this->belongsTo(\App\Models\Feeder\Kelas\KelasKuliah::class, 'id_kelas', 'id_kelas_kuliah');
    }

    /**
     * Relasi ke Master Mata Kuliah
     */
    public function mata_kuliah()
    {
        return $this->belongsTo(\App\Models\Feeder\Matakuliah\ListMataKuliah::class, 'id_matkul', 'id_matkul');
    }
}
