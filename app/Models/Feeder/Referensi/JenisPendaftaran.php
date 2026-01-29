<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class JenisPendaftaran extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_jenis_pendaftaran';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_jenis_daftar',
        'nama_jenis_daftar',
        'untuk_daftar_sekolah',
    ];
}
