<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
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
        Gate::define('admin', function ($user) {
            return $user && $user->role === 'Admin';
        });

        Gate::define('moderator', function ($user) {
            return $user && ($user->role === 'Moderator' || $user->role === 'Admin');
        });
    }
}
