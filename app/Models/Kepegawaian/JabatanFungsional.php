<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JabatanFungsional extends Model
{
    use HasFactory;

    protected $table = 'jabatan_fungsional';
    protected $guarded = ['id'];

    public function riwayatKaryawan()
    {
        return $this->hasMany(KaryawanJabatanFungsional::class, 'jabatan_fungsional_id');
    }
}