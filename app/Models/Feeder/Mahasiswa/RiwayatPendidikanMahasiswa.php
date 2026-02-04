<?php

namespace App\Models\Feeder\Mahasiswa;

use Illuminate\Database\Eloquent\Model;
use App\Models\Feeder\Kelas\{
    ListPerkuliahanMahasiswa,
    PesertaKelaskuliah,
};

class RiwayatPendidikanMahasiswa extends Model
{
    //
    protected $table = 'riwayat_pendidikan_mahasiswas';
    protected $guarded = [];

    /**
     * Relasi ke List Perkuliahan (IPS/IPK per semester)
     */
    public function perkuliahan()
    {
        return $this->hasMany(ListPerkuliahanMahasiswa::class, 'id_registrasi_mahasiswa', 'id_registrasi_mahasiswa');
    }

    /**
     * Relasi ke Kelas yang diikuti
     */
    public function peserta_kelas()
    {
        return $this->hasMany(PesertaKelaskuliah::class, 'id_registrasi_mahasiswa', 'id_registrasi_mahasiswa');
    }
}
