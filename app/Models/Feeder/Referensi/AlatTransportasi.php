<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class AlatTransportasi extends Model
{

    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_alat_transportasi';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_alat_transportasi',
        'nama_alat_transportasi',
    ];
}
