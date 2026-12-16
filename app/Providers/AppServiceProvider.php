<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('teknisi', function ($user) {
            return $user->role === 'teknisi';
        });

        Gate::define('pelapor', function ($user) {
            return $user->role === 'pelapor';
        });
    }
}
