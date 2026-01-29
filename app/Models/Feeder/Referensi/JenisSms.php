<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class JenisSms extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_jenis_sms';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_jenis_sms',
        'nama_jenis_sms',
    ];
}
