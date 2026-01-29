<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class JenisEvaluasi extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_jenis_evaluasi';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_jenis_evaluasi',
        'nama_jenis_evaluasi',
    ];
}
