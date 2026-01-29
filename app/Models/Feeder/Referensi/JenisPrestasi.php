<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class JenisPrestasi extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_jenis_prestasi';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_jenis_prestasi',
        'nama_jenis_prestasi',
    ];
}
