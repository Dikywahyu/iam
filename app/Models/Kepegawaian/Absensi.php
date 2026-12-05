<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensis';

    // Mengizinkan mass assignment untuk seluruh kolom
    protected $guarded = ['id'];

    /**
     * Relasi opsional ke Karyawan berdasarkan datauser_id atau user_id
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'datauser_id', 'user_id');
    }
}