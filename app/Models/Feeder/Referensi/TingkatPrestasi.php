<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class TingkatPrestasi extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_tingkat_prestasi';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_tingkat_prestasi',
        'nama_tingkat_prestasi',
    ];
}
