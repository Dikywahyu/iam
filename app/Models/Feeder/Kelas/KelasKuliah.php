<?php

namespace App\Models\Feeder\Kelas;

use Illuminate\Database\Eloquent\Model;

class KelasKuliah extends Model
{
    //
    protected $table = 'kelas_kuliahs';
    protected $guarded = [];

    // Relasi ke Peserta (Satu kelas memiliki banyak mahasiswa)
    public function peserta()
    {
        return $this->hasMany(PesertaKelaskuliah::class, 'id_kelas_kuliah', 'id_kelas_kuliah');
    }

    // Relasi ke Komponen Evaluasi (Satu kelas memiliki banyak bobot nilai)
    public function komponen_evaluasi()
    {
        return $this->hasMany(KomponenEvaluasiKelas::class, 'id_kelas_kuliah', 'id_kelas_kuliah');
    }
}
