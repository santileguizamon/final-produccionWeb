<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CanchaController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // Esta ruta redirige automáticamente según el rol
    $user = Auth::user();
    return match($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'empleado' => redirect()->route('empleado.dashboard'),
        default => redirect()->route('usuario.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//dashboards luego de iniciar sesion
Route::get('/redirect', function () {
    $role = Auth::user()->role;
    return match($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'empleado' => redirect()->route('empleado.dashboard'),
        default => redirect()->route('usuario.dashboard'),
    };
})->middleware('auth');

Route::middleware(['auth', 'rol:usuario'])->get('/usuario/dashboard', fn() => view('layouts.usuarios.dashboard'))->name('usuario.dashboard');
Route::middleware(['auth', 'rol:empleado'])->get('/empleado', fn() => view('layouts.empleados.dashboard'))->name('empleado.dashboard');
Route::middleware(['auth', 'rol:admin'])->get('/admin', fn() => view('layouts.admin.dashboard'))->name('admin.dashboard');

// Rutas para gestion de canchas
Route::middleware(['auth', 'rol:admin'])->group(function () {
    Route::get('canchas/create', [CanchaController::class, 'create'])->name('canchas.create');
    Route::post('canchas', [CanchaController::class, 'store'])->name('canchas.store');
    Route::get('canchas/{cancha}/edit', [CanchaController::class, 'edit'])->name('canchas.edit');
    Route::put('canchas/{cancha}', [CanchaController::class, 'update'])->name('canchas.update');
    Route::delete('canchas/{cancha}', [CanchaController::class, 'destroy'])->name('canchas.destroy');
    Route::patch('canchas/{cancha}/estado', [CanchaController::class, 'toggleEstado'])->name('canchas.toggleEstado');
});

Route::middleware(['auth', 'rol:empleado,admin'])->get('canchas', [CanchaController::class, 'index'])->name('canchas.index');

// Rutas para gestion de reservas 
Route::middleware('auth')->group(function () {
    // Crear con pasos
    Route::get('reservas/crear', [ReservaController::class, 'pasoUno'])->name('reservas.crear.paso1');
    Route::post('reservas/crear', [ReservaController::class, 'pasoDos'])->name('reservas.crear.paso2');
    Route::post('reservas/confirmar', [ReservaController::class, 'store'])->name('reservas.store');

    // Listado (para todos)
    Route::get('reservas', [ReservaController::class, 'index'])->name('reservas.index');

    // Eliminar reserva - usuarios pueden eliminar las suyas, empleado/admin las de todos
    Route::delete('reservas/{reserva}', [ReservaController::class, 'destroy'])->name('reservas.destroy');

    // Solo empleado/admin
    Route::middleware('rol:empleado,admin')->group(function () {
        Route::get('reservas/{reserva}/edit', [ReservaController::class, 'edit'])->name('reservas.edit');
        Route::put('reservas/{reserva}', [ReservaController::class, 'update'])->name('reservas.update');
        // Rutas para gestión de usuarios
        Route::get('usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('usuarios/{usuario}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
        Route::put('usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::delete('usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
    });
});




require __DIR__.'/auth.php';
