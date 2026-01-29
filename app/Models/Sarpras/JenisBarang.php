<?php

namespace App\Models\Sarpras;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahan
use App\Traits\HasHashid; // Tambahan

class JenisBarang extends Model
{
    use HasFactory, HasHashid; // Integrasi Trait

    protected $table = 'jenis_barang';
    protected $guarded = ['id'];
    protected $appends = ['hashid']; // Tambahan

    public function asetIndividual(): HasMany
    {
        return $this->hasMany(AsetIndividual::class, 'jenis_barang_id');
    }

    public function pengadaan(): HasMany
    {
        return $this->hasMany(Pengadaan::class, 'jenis_barang_id');
    }

    public function stokHabisPakai()
    {
        return $this->hasOne(StokHabisPakai::class, 'jenis_barang_id');
    }
}
