<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class StatusKepegawaian extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_status_kepegawaian';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_status_pegawai',
        'nama_status_pegawai',
    ];
}
