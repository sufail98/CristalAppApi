<?php

namespace App\Providers;
use Illuminate\Support\Facades\Broadcast;
use App\Broadcasting\SilentBroadcaster;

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
        Broadcast::extend('silent', function ($app, $config) {
        return new SilentBroadcaster();
    });
    }
}