@extends('layouts.app')

@section('content')
<main class="bg-amber-50 flex-1 py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold mb-8 text-center">Bienvenido, {{ Auth::user()->name }}</h1>
        <div class="flex flex-col md:flex-row justify-center items-center gap-10">
            <!-- Card: Reservar Cancha -->
            <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-200 hover:border-indigo-300" style="width: 100%; max-width: 400px;">
                <h2 class="text-xl font-bold mb-3">Reservar Cancha</h2>
                <p class="mb-6 text-sm text-gray-600">Haz una nueva reserva de forma rápida y sencilla. Selecciona la cancha, fecha y horario que prefieras.</p>
                <a href="{{ route('reservas.crear.paso1') }}" class="inline-block w-full text-center font-semibold px-6 py-3 rounded-md bg-red-600 text-white">
                    Reservar Ahora
                </a>
            </div>
            <!-- Card: Mis Reservas -->
            <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-200 hover:border-indigo-300" style="width: 100%; max-width: 400px; ">
                <h2 class="text-xl font-bold mb-3">Mis Reservas</h2>
                <p class="mb-6 text-sm text-gray-600">Consulta y gestiona todas tus reservas. Revisa las activas, pasadas y próximas.</p>
                <a href="{{ route('reservas.index') }}" class="inline-block w-full text-center font-semibold px-6 py-3 rounded-md bg-red-600 text-white">
                    Ver Reservas
                </a>
            </div>
        </div>
    </div>
</main>
@endsection
