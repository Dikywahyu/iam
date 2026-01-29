<?php

namespace App\Models\Feeder\Nilai;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class DetailNilaiPerkuliahanKelas extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_detail_nilai_perkuliahan_kelas';
    protected $appends = ['hashid'];

    protected $fillable = [
        'id_prodi',
        'nama_program_studi',
        'id_semester',
        'nama_semester',
        'id_matkul',
        'kode_mata_kuliah',
        'nama_mata_kuliah',
        'sks_mata_kuliah',
        'id_kelas_kuliah',
        'nama_kelas_kuliah',
        'id_registrasi_mahasiswa',
        'id_mahasiswa',
        'nim',
        'nama_mahasiswa',
        'jurusan',
        'angkatan',
        'nilai_angka',
        'nilai_indeks',
        'nilai_huruf'
    ];
}
