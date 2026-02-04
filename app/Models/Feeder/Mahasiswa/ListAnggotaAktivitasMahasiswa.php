<?php

namespace App\Models\Feeder\Mahasiswa;

use Illuminate\Database\Eloquent\Model;

class ListAnggotaAktivitasMahasiswa extends Model
{
    //
    protected $table = 'list_anggota_aktivitas_mahasiswas';
    protected $guarded = [];

    /**
     * Relasi balik ke Aktivitas Induk (Modul 8)
     */
    public function aktivitas()
    {
        return $this->belongsTo(ListAktivitasMahasiswa::class, 'id_aktivitas', 'id_aktivitas');
    }

    /**
     * Relasi balik ke profil Induk Mahasiswa
     */
    public function mahasiswa()
    {
        return $this->belongsTo(\App\Models\Feeder\Mahasiswa::class, 'id_registrasi_mahasiswa', 'id_registrasi_mahasiswa');
    }
}
