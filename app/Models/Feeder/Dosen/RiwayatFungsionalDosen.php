<?php

namespace App\Models\Feeder\Dosen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class RiwayatFungsionalDosen extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_riwayat_fungsional_dosen';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_dosen',
        'nidn',
        'nuptk',
        'nama_dosen',
        'id_jabatan_fungsional',
        'nama_jabatan_fungsional',
        'sk_jabatan_fungsional',
        'mulai_sk_jabatan',
    ];
}
