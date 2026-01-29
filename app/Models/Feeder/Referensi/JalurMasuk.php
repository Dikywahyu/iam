<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class JalurMasuk extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_jalur_masuk';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_jalur_masuk',
        'nama_jalur_masuk',
    ];
}
