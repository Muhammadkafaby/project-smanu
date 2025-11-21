<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // === GLOBAL ===
        $middleware->append([
            \Illuminate\Http\Middleware\TrustProxies::class,
            \Illuminate\Http\Middleware\HandleCors::class,
            \Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance::class,
            \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
            \Illuminate\Foundation\Http\Middleware\TrimStrings::class,
            \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        ]);

        // === WEB GROUP ===
        $middleware->web(append: [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
             \App\Http\Middleware\SyncRolesFromAssignments::class, // <-- KEMBALIKAN BARIS INI
             \App\Http\Middleware\ReadOnlyIfEmployeeExited::class,
             \App\Http\Middleware\EnsureActiveAcademicYear::class,

        ]);

        // === ALIAS (untuk dipakai di routes) ===
        $middleware->alias([
            // kalau kamu PUNYA App\Http\Middleware\Authenticate gunakan itu.
            // jika tidak ada, pakai bawaan framework:
            'auth'               => \Illuminate\Auth\Middleware\Authenticate::class,

            'verified'           => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

            // Spatie (perhatikan: \Middleware, bukan \Middlewares)
            'role'               => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'         => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,

            // alias kustommu (pastikan file-nya ADA)
            'active_year'        => \App\Http\Middleware\EnsureActiveAcademicYear::class,
            'employee_readonly'  => \App\Http\Middleware\ReadOnlyIfEmployeeExited::class,
            'sync_roles'         => \App\Http\Middleware\SyncRolesFromAssignments::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
