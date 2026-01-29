<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Agama extends Model
{

    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_agama';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_agama',
        'nama_agama',
    ];
}
