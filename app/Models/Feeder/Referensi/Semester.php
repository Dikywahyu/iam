<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Semester extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_semester';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_semester',
        'id_tahun_ajaran',
        'nama_semester',
        'semester',
        'a_periode_aktif',
        'tanggal_mulai',
        'tanggal_selesai',
    ];
}
