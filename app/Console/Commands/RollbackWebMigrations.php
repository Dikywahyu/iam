<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Migrations\Migrator;

class RollbackWebMigrations extends Command
{
    /**
     * Nama dan tanda tangan perintah konsol.
     *
     * @var string
     */
    protected $signature = 'migrate:rollback:web {--step=1 : Jumlah migrasi yang akan di-rollback}';

    /**
     * Deskripsi perintah konsol.
     *
     * @var string
     */
    protected $description = 'Rollback migrations from the specified "web" path only.';

    /**
     * Eksekusi perintah konsol.
     */
    public function handle(Migrator $migrator)
    {
        // Tetapkan jalur migrasi yang diinginkan
        $path = database_path('migrations/web');

        // Pastikan direktori ada
        if (!is_dir($path)) {
            $this->error("Direktori migrasi tidak ditemukan: {$path}");
            return Command::FAILURE;
        }

        $options = [
            '--path' => $path,
            '--step' => $this->option('step'),
        ];

        $this->info("Rolling back migrations from: {$path}");

        // Panggil perintah rollback dengan opsi jalur yang ditentukan
        Artisan::call('migrate:rollback', $options, $this->output);
    }
}
