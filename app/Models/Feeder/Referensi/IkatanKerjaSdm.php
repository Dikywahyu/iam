<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class IkatanKerjaSdm extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_ikatan_kerja_sdm';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_ikatan_kerja',
        'nama_ikatan_kerja',
    ];
}
