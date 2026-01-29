<?php

namespace App\Models\Sarpras;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahan
use App\Traits\HasHashid; // Tambahan

class Perbaikan extends Model
{
    use HasFactory, HasHashid; // Integrasi Trait

    protected $table = 'perbaikan';
    protected $guarded = ['id'];
    protected $appends = ['hashid']; // Tambahan

    public function asetIndividual(): BelongsTo
    {
        return $this->belongsTo(AsetIndividual::class, 'aset_individual_id');
    }

    public function pelapor(): BelongsTo
    {
        // Ganti App\Models\User jika lokasi Model User Anda berbeda
        return $this->belongsTo(User::class, 'user_id_pelapor');
    }
}
