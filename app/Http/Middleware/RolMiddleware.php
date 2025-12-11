<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RolMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check()) return redirect('/login');

        $rol = Auth::user()->role;

        if ($rol === 'admin' && in_array('empleado', $roles)) return $next($request);

        if (!in_array($rol, $roles)) abort(403, 'Acceso no autorizado.');

        return $next($request);
    }
}