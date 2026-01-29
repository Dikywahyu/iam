<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class KebutuhanKhusus extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_kebutuhan_khusus';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_kebutuhan_khusus',
        'nama_kebutuhan_khusus',
    ];
}
