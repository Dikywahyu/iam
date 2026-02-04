<?php

namespace App\Models\Feeder\Mahasiswa;

use Illuminate\Database\Eloquent\Model;

class ListBimbingMahasiswa extends Model
{
    //
    protected $table = 'list_bimbing_mahasiswas';
    protected $guarded = [];

    /**
     * Relasi balik ke Aktivitas Induk (Modul 8)
     */
    public function aktivitas()
    {
        return $this->belongsTo(ListAktivitasMahasiswa::class, 'id_aktivitas', 'id_aktivitas');
    }

    /**
     * Relasi ke Anggota Mahasiswa melalui Aktivitas
     * Memudahkan melihat siapa saja mahasiswa yang dibimbing oleh dosen ini
     */
    public function anggota_mahasiswa()
    {
        return $this->hasMany(ListAnggotaAktivitasMahasiswa::class, 'id_aktivitas', 'id_aktivitas');
    }
}
