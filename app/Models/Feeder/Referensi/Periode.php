<?php

namespace App\Models\Feeder\Referensi;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Periode extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_periode';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_prodi',
        'kode_prodi',
        'nama_program_studi',
        'status_prodi',
        'jenjang_pendidikan',
        'periode_pelaporan',
        'tipe_periode',
    ];
}
