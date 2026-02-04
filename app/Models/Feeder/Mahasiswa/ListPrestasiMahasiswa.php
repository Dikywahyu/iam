<?php

namespace App\Models\Feeder\Mahasiswa;

use Illuminate\Database\Eloquent\Model;

class ListPrestasiMahasiswa extends Model
{
    //
    protected $table = 'list_prestasi_mahasiswas';
    protected $guarded = [];

    /**
     * Relasi ke profil Induk Mahasiswa
     */
    public function mahasiswa()
    {
        return $this->belongsTo(\App\Models\Feeder\Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    /**
     * Relasi ke Aktivitas Mahasiswa (Jika ada)
     */
    public function aktivitas()
    {
        return $this->belongsTo(ListAktivitasMahasiswa::class, 'id_aktivitas', 'id_aktivitas');
    }
}
