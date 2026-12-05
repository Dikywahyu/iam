<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kepegawaian\Karyawan; // Sesuaikan namespace model Karyawan Anda

class ProgramStudi extends Model
{
    use HasFactory;

    protected $table = 'program_studis';

    protected $fillable = [
        'id_prodi',
        'karyawan_id',
        'kode_program_studi',
        'nama_program_studi',
        'status',
        'id_jenjang_pendidikan',
        'nama_jenjang_pendidikan',
        'homebase',
        'nidn',
        'nuptk',
        'type',
    ];

    /**
     * Relasi ke model Karyawan (Pegawai / Dosen Penanggung Jawab / Kaprodi)
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id', 'id');
    }
}