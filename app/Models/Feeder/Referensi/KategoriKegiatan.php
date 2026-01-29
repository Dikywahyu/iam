<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class KategoriKegiatan extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_kategori_kegiatan';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_kategori_kegiatan',
        'nama_kategori_kegiatan',
    ];
}
