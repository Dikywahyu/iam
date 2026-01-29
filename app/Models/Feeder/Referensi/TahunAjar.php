<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class TahunAjar extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_tahun_ajar';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_tahun_ajaran',
        'nama_tahun_ajaran',
        'a_periode_aktif',
        'tanggal_mulai',
        'tanggal_selesai',
    ];
}
