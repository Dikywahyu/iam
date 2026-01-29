<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Pekerjaan extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_pekerjaan';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_pekerjaan',
        'nama_pekerjaan',
    ];
}
