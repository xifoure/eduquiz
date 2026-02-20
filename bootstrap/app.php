<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule; // <--- Import ini untuk Schedule
use App\Http\Middleware\UserActivity;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // --- Middleware UserActivity ke Grup Web ---
        $middleware->web(append: [
            UserActivity::class,
        ]);

        // --- Alias untuk Spatie & Custom Middleware ---
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'admin.domain' => \App\Http\Middleware\EnsureAdminDomain::class,
            'user.domain'  => \App\Http\Middleware\EnsureUserDomain::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->withSchedule(function (Schedule $schedule): void {
        // Menjalankan perintah update token setiap 1 menit di local
        if (env('APP_ENV') == 'local') {
            $schedule->command('quiz:update-tokens')->everyMinute();
        }

        // Menjalankan perintah update token setiap 15 menit di production
        $schedule->command('quiz:update-tokens')->everyFifteenMinutes();
    })
    ->create();
