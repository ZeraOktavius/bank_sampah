<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        // Railway serves this application over HTTPS. Force generated asset,
        // route, and URL links to use HTTPS in production to prevent
        // Mixed Content errors when the app is behind Railway's proxy.
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
