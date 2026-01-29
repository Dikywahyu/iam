<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class LevelWilayah extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_level_wilayah';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_level_wilayah',
        'nama_level_wilayah',
    ];
}
