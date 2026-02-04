<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //  PENTING: Menentukan default string length untuk menghindari error pada MySQL versi lama
        Schema::defaultStringLength(191);

        // DAFTARKAN PATH MIGRATIONS KHUSUS UNTUK SISTEM GAJI
        // Ini memberitahu Laravel bahwa ada file migrasi tambahan di subfolder 'gaji'
        $this->loadMigrationsFrom(database_path('migrations/Feeder'));
        $this->loadMigrationsFrom(database_path('migrations/Feeder/nilai'));
        $this->loadMigrationsFrom(database_path('migrations/Feeder/dosen'));
        $this->loadMigrationsFrom(database_path('migrations/Feeder/kelas'));
        $this->loadMigrationsFrom(database_path('migrations/Feeder/referensi'));
        $this->loadMigrationsFrom(database_path('migrations/Feeder/Periode'));
        $this->loadMigrationsFrom(database_path('migrations/Feeder/Mahasiswa'));
        $this->loadMigrationsFrom(database_path('migrations/Feeder/MataKuliah'));
        $this->loadMigrationsFrom(database_path('migrations/Gaji'));
        $this->loadMigrationsFrom(database_path('migrations/Liputan'));
        $this->loadMigrationsFrom(database_path('migrations/Tasks'));
        $this->loadMigrationsFrom(database_path('migrations/Sarpras'));
        $this->loadMigrationsFrom(database_path('migrations/Surat'));
    }
}
