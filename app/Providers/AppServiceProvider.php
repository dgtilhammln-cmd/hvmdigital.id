<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Passport;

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
        if (config('app.env') === 'production') {
            URL::forceScheme('https');

            $appUrl = rtrim((string) config('app.url', ''), '/');
            if ($appUrl !== '') {
                URL::forceRootUrl($appUrl);
            }
        }

        if (class_exists(Passport::class)) {
            Passport::tokensCan([
                'mcp:use' => 'Mengelola artikel blog, kategori, portofolio, dan upload gambar lewat MCP',
            ]);
            Passport::authorizationView('mcp.oauth-authorize');
        }
    }
}
