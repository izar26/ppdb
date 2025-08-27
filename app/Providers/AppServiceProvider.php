<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // <-- TAMBAHKAN INI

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
        // Definisikan Gate untuk role 'admin' dan 'siswa' di sini
        Gate::define('admin', function ($user) {
            return $user->role == 'admin';
        });

        Gate::define('siswa', function ($user) {
            return $user->role == 'siswa';
        });
    }
}