<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Wilayah extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_wilayah';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_level_wilayah',
        'id_wilayah',
        'id_negara',
        'nama_wilayah',
        'id_induk_wilayah',
    ];
}
