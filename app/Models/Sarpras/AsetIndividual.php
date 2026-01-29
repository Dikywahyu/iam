<?php

namespace App\Models\Sarpras;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahan
use App\Traits\HasHashid; // Tambahan

class AsetIndividual extends Model
{
    use HasFactory, HasHashid; // Integrasi Trait

    protected $table = 'aset_individual';
    protected $guarded = ['id'];
    protected $appends = ['hashid']; // Tambahan

    public function jenisBarang(): BelongsTo
    {
        return $this->belongsTo(JenisBarang::class, 'jenis_barang_id');
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'aset_individual_id');
    }

    public function perbaikan(): HasMany
    {
        return $this->hasMany(Perbaikan::class, 'aset_individual_id');
    }

    public function pemusnahan(): HasMany
    {
        return $this->hasMany(Pemusnahan::class, 'aset_individual_id');
    }
}
