<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class JenisSertifikasi extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_jenis_sertifikasi';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_jenis_sertifikasi',
        'nama_jenis_sertifikasi',
    ];
}
