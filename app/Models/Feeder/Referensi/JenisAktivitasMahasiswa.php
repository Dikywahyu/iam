<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;

class JenisAktivitasMahasiswa extends Model
{
    //
    protected $table = 'jenis_aktivitas_mahasiswas';
    protected $guarded = [];

    /**
     * Scope untuk memfilter jenis aktivitas Kampus Merdeka (MBKM)
     */
    public function scopeMbkm($query)
    {
        return $query->where('untuk_kampus_merdeka', true);
    }
}
