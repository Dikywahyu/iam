<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class JenjangPendidikan extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_jenjang_pendidikan';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_jenjang_didik',
        'nama_jenjang_didik',
    ];
}
