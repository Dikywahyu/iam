<?php

namespace App\Models\Sarpras;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahan
use App\Traits\HasHashid; // Tambahan

class Ruangan extends Model
{
    use HasFactory, HasHashid; // Integrasi Trait

    protected $table = 'ruangan';
    protected $guarded = ['id'];
    protected $appends = ['hashid']; // Tambahan

    public function peminjamanRuangan(): HasMany
    {
        return $this->hasMany(PeminjamanRuangan::class, 'ruangan_id');
    }
}
