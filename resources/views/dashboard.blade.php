@php
    // Redirigir según el rol del usuario
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') {
            header('Location: ' . route('admin.dashboard'));
            exit;
        } elseif ($role === 'empleado') {
            header('Location: ' . route('empleado.dashboard'));
            exit;
        } else {
            header('Location: ' . route('usuario.dashboard'));
            exit;
        }
    }
@endphp

@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <p>Redirigiendo a tu dashboard...</p>
            </div>
        </div>
    </div>
</div>
@endsection
