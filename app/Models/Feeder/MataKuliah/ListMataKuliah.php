<?php

namespace App\Models\Feeder\MataKuliah;

use Illuminate\Database\Eloquent\Model;

class ListMataKuliah extends Model
{
    //
    protected $table = 'list_mata_kuliahs';
    protected $guarded = [];

    /**
     * Relasi ke Kelas Kuliah (Satu MK bisa dibuka di banyak kelas)
     */
    public function kelas_kuliah()
    {
        return $this->hasMany(\App\Models\Feeder\Kelas\KelasKuliah::class, 'id_matkul', 'id_matkul');
    }

    /**
     * Relasi ke Transkrip (Melihat histori nilai MK ini)
     */
    public function transkrip()
    {
        return $this->hasMany(\App\Models\Feeder\Mahasiswa\TranskripMahasiswa::class, 'id_matkul', 'id_matkul');
    }
}
