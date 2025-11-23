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
        $roleMiddleware = 'Spatie\\Permission\\Middleware\\RoleMiddleware';
        $permissionMiddleware = 'Spatie\\Permission\\Middleware\\PermissionMiddleware';
        $roleOrPermissionMiddleware = 'Spatie\\Permission\\Middleware\\RoleOrPermissionMiddleware';

        if (class_exists($roleMiddleware) && class_exists($permissionMiddleware) && class_exists($roleOrPermissionMiddleware)) {
            $middleware->alias([
                'role' => $roleMiddleware,
                'permission' => $permissionMiddleware,
                'role_or_permission' => $roleOrPermissionMiddleware,
            ]);
        }
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
