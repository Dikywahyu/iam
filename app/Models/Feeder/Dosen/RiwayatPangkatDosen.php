<?php

namespace App\Models\Feeder\Dosen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class RiwayatPangkatDosen extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_riwayat_pangkat_dosen';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_dosen',
        'nidn',
        'nuptk',
        'nama_dosen',
        'id_pangkat_golongan',
        'nama_pangkat_golongan',
        'sk_pangkat',
        'tanggal_sk_pangkat',
        'mulai_sk_pangkat',
        'masa_kerja_dalam_tahun',
        'masa_kerja_dalam_bulan',
    ];
}
