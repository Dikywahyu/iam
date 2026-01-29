<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class JenisTinggal extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_jenis_tinggal';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_jenis_tinggal',
        'nama_jenis_tinggal',
    ];
}
