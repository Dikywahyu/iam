<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;


class BentukPendidikan extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_bentuk_pendidikan';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_bentuk_pendidikan',
        'nama_bentuk_pendidikan',
    ];
}
