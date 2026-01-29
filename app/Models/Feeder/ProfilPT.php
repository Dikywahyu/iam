<?php

namespace App\Models\Feeder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasHashid;

class ProfilPT extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_profil_p_t_s';
    protected $appends = ['hashid'];

    protected $fillable = [
        'id_perguruan_tinggi',
        'kode_perguruan_tinggi',
        'nama_perguruan_tinggi',
        'telepon',
        'faximile',
        'email',
        'website',
        'jalan',
        'dusun',
        'rt_rw',
        'kelurahan',
        'kode_pos',
        'id_wilayah',
        'nama_wilayah',
        'lintang_bujur',
        'bank',
        'unit_cabang',
        'nomor_rekening',
        'mbs',
        'luas_tanah_milik',
        'luas_tanah_bukan_milik',
        'sk_pendirian',
        'tanggal_sk_pendirian',
        'id_status_milik',
        'nama_status_milik',
        'status_perguruan_tinggi',
        'sk_izin_operasional',
        'tanggal_izin_operasional',
    ];
}
