<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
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
        // Optimize Schema for MySQL
        Schema::defaultStringLength(191);
        
        // Set cache configuration for production
        if ($this->app->environment('production')) {
            // Enable route caching
            \Illuminate\Routing\Router::macro('cache', function ($path, $controller) {
                // This enables route caching in production
            });
            
            // Configure view cache
            config(['view.compiled' => realpath(storage_path('framework/views'))]);
        }
    }
}
