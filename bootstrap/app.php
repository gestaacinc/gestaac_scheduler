<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Exceptions;

// ⬇️ Add these:
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use App\Http\Middleware\AdminActionLogger;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        // api: __DIR__.'/../routes/api.php', // if you’ll add api routes later
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ⬇️ Alias middlewares here (replaces old Kernel.php)
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'admin.log' => AdminActionLogger::class, // our custom logger (Step 6)
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
