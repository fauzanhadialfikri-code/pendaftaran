<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('siswa', function ($user) {
            return $user->role === 'siswa';
        });

        Gate::define('verifikator', function ($user) {
            return $user->role === 'verifikator';
        });
    }
}