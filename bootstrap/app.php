<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'track/*',
            'mcp',
            'mcp/*',
            'oauth/register',
            'oauth/token',
        ]);
        $middleware->redirectGuestsTo(function (\Illuminate\Http\Request $request) {
            if ($request->is('oauth/*') || $request->is('admin/*')) {
                return route('admin.login');
            }
            return route('login');
        });
        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\AdminAuth::class,
            'admin.role' => \App\Http\Middleware\AdminRoleMiddleware::class,
            'mcp.auth'   => \App\Http\Middleware\McpBearerAuth::class,
        ]);
        // Cache-Control headers untuk halaman publik (SEO indexing fix)
        $middleware->web(append: [
            \App\Http\Middleware\PublicCacheHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
