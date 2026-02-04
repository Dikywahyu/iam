<?php

namespace App\Models\Feeder\Mahasiswa;

use Illuminate\Database\Eloquent\Model;
use App\Models\Feeder\Referensi\{
    JenisAktivitasMahasiswa,
};

class ListAktivitasMahasiswa extends Model
{
    //
    protected $table = 'list_aktivitas_mahasiswas';
    protected $guarded = [];

    /**
     * Relasi ke Jenis Aktivitas (Modul 7)
     */
    public function jenis_aktivitas()
    {
        return $this->belongsTo(JenisAktivitasMahasiswa::class, 'id_jenis_aktivitas', 'id_jenis_aktivitas');
    }
}
