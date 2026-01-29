<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Pembiayaan extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_pembiayaan';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_pembiayaan',
        'nama_pembiayaan',
    ];
}
