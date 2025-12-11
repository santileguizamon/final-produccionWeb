@extends('layouts.app')

@section('content')
<main class="bg-white min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-black-900 mb-8">Panel de Administrador</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Card: Gestionar Canchas -->
            <a href="{{ route('canchas.index') }}" class="block bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-300 p-6 text-center border border-gray-200 hover:border-gray-300">
                <span class="inline-block mb-3 text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                    </svg>
                </span>
                <span class="block text-lg font-semibold text-gray-900">Gestionar Canchas</span>
                <span class="block text-sm text-gray-500 mt-2">Ver, crear y editar canchas</span>
            </a>
            <!-- Card: Gestionar Reservas -->
            <a href="{{ route('reservas.index') }}" class="block bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-300 p-6 text-center border border-gray-200 hover:border-gray-300">
                <span class="inline-block mb-3 text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </span>
                <span class="block text-lg font-semibold text-gray-900">Gestionar Reservas</span>
                <span class="block text-sm text-gray-500 mt-2">Ver y administrar todas las reservas</span>
            </a>
            <!-- Card: Gestionar Usuarios -->
            <a href="{{ route('usuarios.index') }}" class="block bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-300 p-6 text-center border border-gray-200 hover:border-gray-300">
                <span class="inline-block mb-3 text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20h6M3 20h5v-2a4 4 0 013-3.87M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </span>
                <span class="block text-lg font-semibold text-gray-900">Gestionar Usuarios</span>
                <span class="block text-sm text-gray-500 mt-2">Ver y administrar usuarios del sistema</span>
            </a>
        </div>
    </div>
</main>

@endsection
