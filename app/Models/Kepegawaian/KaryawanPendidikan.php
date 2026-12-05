<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KaryawanPendidikan extends Model
{
    use HasFactory;

    protected $table = 'karyawan_pendidikans';

    protected $guarded = ['id'];

    /**
     * Relasi ke tabel Karyawan
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id', 'id');
    }
}