<?php

namespace App\Models\Sarpras;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasHashid;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StokHabisPakai extends Model
{
    //
    use HasFactory, HasHashid; // Integrasi Trait

    protected $table = 'stok_habis_pakai';
    protected $guarded = ['id'];
    protected $appends = ['hashid']; // Tambahan

    public function jenisBarang()
    {
        return $this->belongsTo(JenisBarang::class, 'jenis_barang_id');
    }
}
