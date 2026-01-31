<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $now = Carbon::now();

        $data = [
            [
                'id' => 1,
                'nama_surat' => 'Surat Keterangan Aktif Kuliah',
                'kode_surat' => 'SK-AKTIF',
                'format_nomor_surat' => '{no}/ITICM/A/{month}/ {year}',
                'file_template' => 'surat.pengajuan-surat.skak',
                'fields' => json_encode(['keperluan']),
                'is_active' => 1,
                'created_at' => '2026-01-29 05:52:51',
                'updated_at' => '2026-01-30 07:28:32',
            ],
            [
                'id' => 2,
                'nama_surat' => 'Surat Pengantar Magang/PKL',
                'kode_surat' => 'SP-PKL',
                'format_nomor_surat' => '{no}/ITICM/C/BAAK/{month}/ {year}',
                'file_template' => null,
                'fields' => json_encode(['nama_pt', 'perihal', 'waktu_pelaksanaan']),
                'is_active' => 1,
                'created_at' => '2026-01-29 06:00:57',
                'updated_at' => '2026-01-29 06:00:57',
            ],
            [
                'id' => 3,
                'nama_surat' => 'Surat Izin Penelitian',
                'kode_surat' => 'SI-RISET',
                'format_nomor_surat' => '{no}/ITICM/A/{month}/ {year}',
                'file_template' => null,
                'fields' => json_encode(['nama_pt', 'keperluan', 'waktu_pelaksanaan']),
                'is_active' => 1,
                'created_at' => '2026-01-29 06:08:45',
                'updated_at' => '2026-01-29 06:08:45',
            ],
            [
                'id' => 4,
                'nama_surat' => 'Surat Permohonan Cuti',
                'kode_surat' => 'SP-CUTI',
                'format_nomor_surat' => '{no}/ITICM/C/BAAK/{month}/ {year}',
                'file_template' => null,
                'fields' => json_encode(['semester']),
                'is_active' => 1,
                'created_at' => '2026-01-29 06:09:42',
                'updated_at' => '2026-01-29 06:09:42',
            ],
        ];

        foreach ($data as $item) {
            // Cek berdasarkan kode_surat. Jika sudah ada, maka update. Jika belum, maka insert.
            DB::table('jenis_surats')->updateOrInsert(
                ['kode_surat' => $item['kode_surat']], // Kondisi unik sebagai pengecek
                $item // Data yang akan dimasukkan/diperbarui
            );
        }
    }
}
