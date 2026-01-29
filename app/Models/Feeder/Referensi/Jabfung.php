<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Jabfung extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_jabfung';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_jabatan_fungsional',
        'nama_jabatan_fungsional',
    ];
}
