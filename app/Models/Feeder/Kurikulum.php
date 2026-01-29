<?php

namespace App\Models\Feeder;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class Kurikulum extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_referensi_kurikulum';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_kurikulum',
        'nama_kurikulum',
        'id_prodi',
        'nama_program_studi',
        'id_semester',
        'semester_mulai_berlaku',
        'jumlah_sks_lulus',
        'jumlah_sks_wajib',
        'jumlah_sks_pilihan',
        'jumlah_sks_mata_kuliah_wajib',
        'jumlah_sks_mata_kuliah_pilihan',
    ];
}
