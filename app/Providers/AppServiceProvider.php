<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Gate;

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
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });
    }
}
