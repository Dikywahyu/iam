<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class DeleteUsersWithoutRole extends Command
{
    /**
     * Nama perintah yang akan diketik di terminal.
     *
     * @var string
     */
    protected $signature = 'users:clean-norole';

    /**
     * Deskripsi perintah.
     *
     * @var string
     */
    protected $description = 'Menghapus semua user yang tidak memiliki role beserta progress bar';

    /**
     * Eksekusi perintah command.
     */
    public function handle()
    {
        // Mencari semua user yang tidak memiliki relasi di tabel roles (Spatie)
        $users = User::doesntHave('roles')->get();

        if ($users->isEmpty()) {
            $this->info('Mantap! Tidak ada user tanpa role yang ditemukan.');
            return Command::SUCCESS;
        }

        $count = $users->count();
        $this->warn("Ditemukan {$count} user tanpa role. Memulai proses penghapusan...");

        // Membuat instance Progress Bar berdasarkan jumlah user yang ditemukan
        $bar = $this->output->createProgressBar($count);
        $bar->start();

        $deletedUsersData = [];

        foreach ($users as $user) {
            // Simpan data user ke dalam array sebelum dihapus untuk laporan
            $deletedUsersData[] = [
                'ID' => $user->id,
                'Nama' => $user->name,
                'Email' => $user->email,
            ];

            // Eksekusi hapus user
            $user->delete();

            // Majukan indikator progress bar 1 langkah
            $bar->advance();
        }

        // Selesaikan progress bar
        $bar->finish();
        
        // Memberikan jarak baris agar rapi di terminal
        $this->newLine(2);

        // Menampilkan tabel berisi siapa saja yang telah dihapus
        $this->info('Proses selesai. Berikut adalah daftar user yang telah dihapus:');
        $this->table(
            ['ID', 'Nama', 'Email'], 
            $deletedUsersData
        );

        $this->info("Total {$count} user berhasil dibersihkan dari database.");
        
        return Command::SUCCESS;
    }
}