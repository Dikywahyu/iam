<?php

namespace App\Models\Sarpras;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahan
use App\Traits\HasHashid; // Tambahan

class Pemusnahan extends Model
{
    use HasFactory, HasHashid; // Integrasi Trait

    protected $table = 'pemusnahan';
    protected $guarded = ['id'];
    protected $appends = ['hashid']; // Tambahan

    public function asetIndividual(): BelongsTo
    {
        return $this->belongsTo(AsetIndividual::class, 'aset_individual_id');
    }
}
