<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (
            $this->app->environment('production')
            || request()->isSecure()
            || request()->header('x-forwarded-proto') === 'https'
        ) {
            URL::forceScheme('https');
        }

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