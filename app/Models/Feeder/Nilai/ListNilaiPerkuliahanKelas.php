<?php

namespace App\Models\Feeder\Nilai;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class ListNilaiPerkuliahanKelas extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_list_nilai_perkuliahan_kelas';
    protected $appends = ['hashid'];

    protected $fillable = [
        'id_kelas_kuliah',
        'id_matkul',
        'kode_mata_kuliah',
        'nama_mata_kuliah',
        'nama_kelas_kuliah',
        'sks_mata_kuliah',
        'jumlah_mahasiswa_krs',
        'jumlah_mahasiswa_dapat_nilai',
        'sks_tm',
        'sks_prak',
        'sks_prak_lap',
        'sks_sim',
        'bahasan_case',
        'bahasan_case',
        'a_selenggara_pditt',
        'a_pengguna_pditt',
        'kuota_pditt',
        'tgl_mulai_koas',
        'tgl_selesai_koas',
        'id_mou',
        'id_kls_pditt',
        'id_sms',
        'id_smt',
        'tgl_create',
        'lingkup_kelas',
        'mode_kuliah',
        'nm_smt',
        'nama_prodi',
        'status_sync'
    ];
}
