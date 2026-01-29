<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Penghasilan extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_penghasilan';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_penghasilan',
        'nama_penghasilan',
    ];
}
