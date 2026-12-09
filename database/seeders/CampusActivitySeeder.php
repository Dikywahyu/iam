<?php

namespace Database\Seeders;

use App\Models\ActivityFeed\ActivityPost;
use App\Models\ActivityFeed\ActivityPostAttachment;
use App\Models\ActivityFeed\ActivityPostComment;
use App\Models\ActivityFeed\ActivityPostMention;
use App\Models\ActivityFeed\ActivityPostReaction;
use App\Models\Kepegawaian\Karyawan;
use App\Models\Kepegawaian\UnitKerja;
use App\Models\User;
use App\Services\ActivityFeed\ActivityFeedService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class CampusActivitySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan Role tersedia
        $roleNames = ['Rektor', 'Dekan', 'Kepegawaian', 'Dosen', 'Tendik'];
        foreach ($roleNames as $rName) {
            Role::firstOrCreate(['name' => $rName, 'guard_name' => 'web']);
        }

        // 2. Pastikan Unit Kerja demo tersedia
        $unitFT = UnitKerja::firstOrCreate(
            ['kode_unit' => 'FT'],
            ['nama_unit' => 'Fakultas Teknik', 'jenis_unit' => 'Fakultas', 'status_aktif' => true]
        );
        $unitKepeg = UnitKerja::firstOrCreate(
            ['kode_unit' => 'SDM'],
            ['nama_unit' => 'Biro Kepegawaian & SDM', 'jenis_unit' => 'Biro', 'status_aktif' => true]
        );
        $unitBaak = UnitKerja::firstOrCreate(
            ['kode_unit' => 'BAAK'],
            ['nama_unit' => 'Biro Administrasi Akademik (BAAK)', 'jenis_unit' => 'Biro', 'status_aktif' => true]
        );
        $unitRektorat = UnitKerja::firstOrCreate(
            ['kode_unit' => 'REK'],
            ['nama_unit' => 'Rektorat CWCU', 'jenis_unit' => 'Pimpinan', 'status_aktif' => true]
        );

        // 3. Buat User Demo (Rektor, Dekan FT, Staf Kepegawaian, 3 Dosen, 3 Tendik)
        $demoUsers = [
            ['email' => 'rektor.demo@cwcu.ac.id',      'name' => 'Prof. Dr. Hendra Wijaya, M.T.',    'role' => 'Rektor',      'unit' => $unitRektorat, 'jabatan' => 'Rektor'],
            ['email' => 'dekan.ft.demo@cwcu.ac.id',    'name' => 'Dr. Ir. Ratna Sari, M.Kom.',       'role' => 'Dekan',       'unit' => $unitFT,       'jabatan' => 'Dekan Fakultas Teknik'],
            ['email' => 'kepegawaian.demo@cwcu.ac.id', 'name' => 'Siti Nurhaliza, S.Psi.',           'role' => 'Kepegawaian', 'unit' => $unitKepeg,    'jabatan' => 'Staf Kepegawaian'],
            ['email' => 'dosen1.demo@cwcu.ac.id',      'name' => 'Budi Santoso, M.Kom.',             'role' => 'Dosen',       'unit' => $unitFT,       'jabatan' => 'Dosen Informatika'],
            ['email' => 'dosen2.demo@cwcu.ac.id',      'name' => 'Dr. Ayu Lestari, M.T.',            'role' => 'Dosen',       'unit' => $unitFT,       'jabatan' => 'Dosen Teknik Sipil'],
            ['email' => 'dosen3.demo@cwcu.ac.id',      'name' => 'Ahmad Fauzi, M.Sc.',               'role' => 'Dosen',       'unit' => $unitFT,       'jabatan' => 'Dosen Sistem Informasi'],
            ['email' => 'tendik1.demo@cwcu.ac.id',     'name' => 'Rina Marlina, S.E.',               'role' => 'Tendik',      'unit' => $unitBaak,     'jabatan' => 'Staf Pelayanan Akademik'],
            ['email' => 'tendik2.demo@cwcu.ac.id',     'name' => 'Dimas Pratama, A.Md.',             'role' => 'Tendik',      'unit' => $unitFT,       'jabatan' => 'Laboran Fakultas Teknik'],
            ['email' => 'tendik3.demo@cwcu.ac.id',     'name' => 'Yuni Kartika, S.Sos.',             'role' => 'Tendik',      'unit' => $unitKepeg,    'jabatan' => 'Staf Administrasi SDM'],
        ];

        $users = [];
        foreach ($demoUsers as $idx => $item) {
            $u = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name'              => $item['name'],
                    'password'          => Hash::make('password123'),
                    'email_verified_at' => now(),
                    'position_title'    => $item['jabatan'],
                ]
            );
            if (!$u->hasRole($item['role'])) {
                $u->assignRole($item['role']);
            }
            Karyawan::firstOrCreate(
                ['user_id_login' => $u->id],
                [
                    'user_id'        => 'DEMO-' . (1000 + $idx),
                    'first_name'     => $item['name'],
                    'email'          => $item['email'],
                    'unit_kerja_id'  => $item['unit']->id,
                    'unit_kerja'     => $item['unit']->nama_unit,
                    'jabatan'        => $item['jabatan'],
                    'type'           => $item['role'],
                    'status_pegawai' => 'Aktif',
                ]
            );
            $users[$item['email']] = $u;
        }

        // Hubungkan Dekan FT sebagai Penanggung Jawab Fakultas Teknik
        $unitFT->penanggungJawabs()->syncWithoutDetaching([$users['dekan.ft.demo@cwcu.ac.id']->id]);

        if (ActivityPost::count() > 0) {
            return;
        }

        // 4. Buat gambar placeholder SVG lokal di disk public
        $demoImages = [
            'activity-feed/demo/kegiatan-kuliah.svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450"><defs><linearGradient id="g1" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#4f46e5"/><stop offset="100%" stop-color="#0ea5e9"/></linearGradient></defs><rect width="800" height="450" fill="url(#g1)"/><circle cx="680" cy="90" r="110" fill="rgba(255,255,255,0.12)"/><text x="50%" y="48%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="32" font-weight="bold">Workshop &amp; Pengajaran Praktikum</text><text x="50%" y="58%" dominant-baseline="middle" text-anchor="middle" fill="rgba(255,255,255,0.85)" font-family="Arial, sans-serif" font-size="18">Fakultas Teknik - Universitas Cipta Wacana</text></svg>',
            'activity-feed/demo/kegiatan-pelayanan.svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450"><defs><linearGradient id="g2" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#10b981"/><stop offset="100%" stop-color="#0284c7"/></linearGradient></defs><rect width="800" height="450" fill="url(#g2)"/><circle cx="140" cy="360" r="130" fill="rgba(255,255,255,0.12)"/><text x="50%" y="48%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="32" font-weight="bold">Pelayanan Akademik &amp; Administrasi</text><text x="50%" y="58%" dominant-baseline="middle" text-anchor="middle" fill="rgba(255,255,255,0.85)" font-family="Arial, sans-serif" font-size="18">Biro Administrasi Akademik (BAAK)</text></svg>',
        ];
        foreach ($demoImages as $path => $svg) {
            Storage::disk('public')->put($path, $svg);
        }

        // 5. Seed Postingan Natural Aktivitas Kampus
        $postsSeed = [
            [
                'author'     => $users['dosen1.demo@cwcu.ac.id'],
                'unit_id'    => $unitFT->id,
                'date'       => Carbon::today()->toDateString(),
                'visibility' => 'public',
                'content'    => "Pagi ini menyelesaikan pendampingan praktikum Pemrograman Web bersama mahasiswa semester 5 dan diskusi penyelarasan RPS OBE bersama @Dr. Ir. Ratna Sari, M.Kom.. Semoga proyek akhir mahasiswa siap dipamerkan bulan depan! #Pengajaran #Tridharma",
                'mentions'   => [$users['dekan.ft.demo@cwcu.ac.id']->id],
                'image'      => 'activity-feed/demo/kegiatan-kuliah.svg',
            ],
            [
                'author'     => $users['tendik1.demo@cwcu.ac.id'],
                'unit_id'    => $unitBaak->id,
                'date'       => Carbon::today()->toDateString(),
                'visibility' => 'public',
                'content'    => "Alhamdulillah rekapitulasi berkas yudisium periode Desember untuk 42 mahasiswa sudah selesai diverifikasi bersama tim BAAK. Terima kasih bantuannya @Yuni Kartika, S.Sos. untuk sinkronisasi data! #PelayananAkademik #Administrasi",
                'mentions'   => [$users['tendik3.demo@cwcu.ac.id']->id],
                'image'      => 'activity-feed/demo/kegiatan-pelayanan.svg',
            ],
            [
                'author'     => $users['dosen2.demo@cwcu.ac.id'],
                'unit_id'    => $unitFT->id,
                'date'       => Carbon::yesterday()->toDateString(),
                'visibility' => 'public',
                'content'    => "Submit revisi artikel jurnal terindeks SINTA 2 bersama @Ahmad Fauzi, M.Sc. mengenai optimasi drainase kampus ramah lingkungan. Mohon doa semoga segera accepted! #Penelitian #Tridharma",
                'mentions'   => [$users['dosen3.demo@cwcu.ac.id']->id],
                'image'      => null,
            ],
            [
                'author'     => $users['tendik2.demo@cwcu.ac.id'],
                'unit_id'    => $unitFT->id,
                'date'       => Carbon::yesterday()->toDateString(),
                'visibility' => 'unit',
                'content'    => "Pemeliharaan rutin 25 unit PC Lab Komputer 2 serta instalasi software simulasi jaringan sudah beres 100% siap dipakai kuliah besok. #Administrasi #PelayananAkademik",
                'mentions'   => [],
                'image'      => null,
            ],
            [
                'author'     => $users['kepegawaian.demo@cwcu.ac.id'],
                'unit_id'    => $unitKepeg->id,
                'date'       => Carbon::now()->subDays(2)->toDateString(),
                'visibility' => 'leadership',
                'content'    => "Finalisasi evaluasi kehadiran mingguan Tendik & Dosen serta kesiapan rekap tunjangan akhir tahun untuk dilaporkan pada rapat pimpinan. #Rapat #Administrasi",
                'mentions'   => [],
                'image'      => null,
            ],
        ];

        foreach ($postsSeed as $idx => $row) {
            $post = ActivityPost::create([
                'user_id'       => $row['author']->id,
                'unit_kerja_id' => $row['unit_id'],
                'content'       => $row['content'],
                'hashtags'      => ActivityFeedService::extractHashtags($row['content']),
                'visibility'    => $row['visibility'],
                'activity_date' => $row['date'],
            ]);

            if (!empty($row['image'])) {
                ActivityPostAttachment::create([
                    'post_id'       => $post->id,
                    'file_type'     => 'image',
                    'file_path'     => $row['image'],
                    'original_name' => basename($row['image']),
                    'mime_type'     => 'image/svg+xml',
                    'file_size'     => 1024,
                    'sort_order'    => 0,
                ]);
            }

            if (!empty($row['mentions'])) {
                foreach ($row['mentions'] as $uid) {
                    ActivityPostMention::firstOrCreate([
                        'post_id'           => $post->id,
                        'mentioned_user_id' => $uid,
                    ]);
                }
                ActivityFeedService::notifyMentionedUsers($post, $row['author'], $row['mentions']);
            }

            // Tambah reaksi & komentar natural pada 2 postingan awal
            if ($idx === 0) {
                ActivityPostReaction::create(['post_id' => $post->id, 'user_id' => $users['dekan.ft.demo@cwcu.ac.id']->id, 'reaction_type' => 'clap']);
                ActivityPostReaction::create(['post_id' => $post->id, 'user_id' => $users['rektor.demo@cwcu.ac.id']->id, 'reaction_type' => 'fire']);
                ActivityPostComment::create([
                    'post_id' => $post->id,
                    'user_id' => $users['dekan.ft.demo@cwcu.ac.id']->id,
                    'comment' => 'Mantap Pak Budi! Ditunggu jadwal showcase proyek mahasiswanya bulan depan.',
                ]);
            } elseif ($idx === 1) {
                ActivityPostReaction::create(['post_id' => $post->id, 'user_id' => $users['kepegawaian.demo@cwcu.ac.id']->id, 'reaction_type' => 'love']);
            }
        }
    }
}
