<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

/**
 * Kernel HTTP para Laravel
 * 
 * NOTA: En Laravel 11+, la configuración de middleware se hace principalmente
 * en bootstrap/app.php. Este archivo se mantiene para compatibilidad con
 * código legacy o si necesitas usar métodos específicos del Kernel.
 * 
 * Los middlewares se registran en bootstrap/app.php usando withMiddleware().
 */
class Kernel extends HttpKernel
{
    /**
     * Los middlewares globales de la aplicación.
     * 
     * @var array<int, class-string|string>
     */
    protected $middleware = [
        // En Laravel 12, los middlewares globales se configuran en bootstrap/app.php
    ];

    /**
     * Los grupos de middleware de la aplicación.
     * 
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            // Los middlewares web se configuran en bootstrap/app.php
        ],
        'api' => [
            // Los middlewares API se configuran en bootstrap/app.php
        ],
    ];

    /**
     * Los alias de middleware de la aplicación.
     * 
     * Estos alias se registran automáticamente desde bootstrap/app.php
     * pero se mantienen aquí para referencia y compatibilidad.
     * 
     * @var array<string, class-string|string>
     */
    protected $middlewareAliases = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'rol' => \App\Http\Middleware\RolMiddleware::class,
    ];
}