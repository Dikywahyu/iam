<?php

namespace App\Models\Feeder\Nilai;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class ListSkalaNilaiProdi extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_list_skala_nilai_prodi';
    protected $appends = ['hashid'];

    protected $fillable = [
        'id_bobot_nilai',
        'id_prodi',
        'nama_program_studi',
        'nilai_huruf',
        'nilai_indeks',
        'bobot_nilai_min',
        'bobot_nilai_maks',
        'tgl_create',
        'tanggal_mulai_efektif',
        'tanggal_akhir_efektif',
        'status_sync'
    ];
}
