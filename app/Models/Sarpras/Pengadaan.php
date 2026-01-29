<?php

namespace App\Models\Sarpras;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahan
use App\Traits\HasHashid; // Tambahan

class Pengadaan extends Model
{
    use HasFactory, HasHashid; // Integrasi Trait

    protected $table = 'pengadaan';
    protected $guarded = ['id'];
    protected $appends = ['hashid']; // Tambahan

    public function jenisBarang(): BelongsTo
    {
        return $this->belongsTo(JenisBarang::class, 'jenis_barang_id');
    }
}
