<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class StatusKeaktifanPegawai extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_status_keaktifan_pegawai';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_status_aktif',
        'nama_status_aktif',
    ];
}
