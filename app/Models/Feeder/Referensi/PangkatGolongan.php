<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class PangkatGolongan extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_pangkat_golongan';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_pangkat_golongan',
        'kode_golongan',
        'nama_pangkat',
    ];
}
