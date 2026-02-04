<?php

namespace App\Models\Feeder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasHashid;
use App\Models\Feeder\Mahasiswa\{
    RiwayatPendidikanMahasiswa,
};

use App\Models\Feeder\Kelas\{
    ListPerkuliahanMahasiswa,
    PesertaKelaskuliah,
};

class Mahasiswa extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_mahasiswa';

    protected $appends = ['hashid'];


    protected $fillable = [
        'nama_mahasiswa',
        'nipd',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'id_mahasiswa',
        'id_agama',
        'nama_agama',
        'nik',
        'nisn',
        'npwp',
        'id_negara',
        'kewarganegaraan',
        'jalan',
        'dusun',
        'rt',
        'rw',
        'kelurahan',
        'kode_pos',
        'id_wilayah',
        'nama_wilayah',
        'id_jenis_tinggal',
        'nama_jenis_tinggal',
        'id_alat_transportasi',
        'nama_alat_transportasi',
        'telepon',
        'handphone',
        'email',
        'penerima_kps',
        'nomor_kps',
        'nik_ayah',
        'nama_ayah',
        'tanggal_lahir_ayah',
        'id_pendidikan_ayah',
        'nama_pendidikan_ayah',
        'id_pekerjaan_ayah',
        'nama_pekerjaan_ayah',
        'id_penghasilan_ayah',
        'nama_penghasilan_ayah',
        'nik_ibu',
        'nama_ibu_kandung',
        'tanggal_lahir_ibu',
        'id_pendidikan_ibu',
        'nama_pendidikan_ibu',
        'id_pekerjaan_ibu',
        'nama_pekerjaan_ibu',
        'id_penghasilan_ibu',
        'nama_penghasilan_ibu',
        'nama_wali',
        'tanggal_lahir_wali',
        'id_pendidikan_wali',
        'nama_pendidikan_wali',
        'id_pekerjaan_wali',
        'nama_pekerjaan_wali',
        'id_penghasilan_wali',
        'nama_penghasilan_wali',
        'id_kebutuhan_khusus_mahasiswa',
        'nama_kebutuhan_khusus_mahasiswa',
        'id_kebutuhan_khusus_ayah',
        'nama_kebutuhan_khusus_ayah',
        'id_kebutuhan_khusus_ibu',
        'nama_kebutuhan_khusus_ibu',
        'kode_perguruan_tinggi',
        'ipk',
        'total_sks',
        'id_sms',
        'id_prodi',
        'id_status_mahasiswa',
        'nim',
        'id_periode',
        'id_registrasi_mahasiswa',
        'id_periode_keluar',
        'tanggal_keluar',
        'last_update',
        'tgl_create',
        'status_sync',
    ];

    // Relasi ke List Perkuliahan (IPS/IPK per Semester)
    public function list_perkuliahan()
    {
        return $this->hasMany(ListPerkuliahanMahasiswa::class, 'id_registrasi_mahasiswa', 'id_registrasi_mahasiswa');
    }

    // Relasi ke Kelas yang diikuti (KRS)
    public function peserta_kelas()
    {
        return $this->hasMany(PesertaKelaskuliah::class, 'id_registrasi_mahasiswa', 'id_registrasi_mahasiswa');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'id_prodi', 'id_prodi');
    }

    public function periode()
    {
        // Relasi ke tabel feeder_referensi_periode
        return $this->belongsTo(\App\Models\Feeder\Referensi\Periode::class, 'id_periode', 'periode_pelaporan');
    }

    public function riwayat_pendidikan()
    {
        return $this->hasMany(RiwayatPendidikanMahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }
}
