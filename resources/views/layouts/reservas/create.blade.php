@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Reservar Cancha</h1>

    @if($errors->any())
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow rounded-lg">
        @if($step === 1)
            <form method="POST" action="{{ route('reservas.crear.paso2') }}" class="p-6">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Cancha</label>
                    <select name="tipo_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" 
                            required>
                        <option value="">Seleccione un tipo</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}">{{ $tipo->nombre }} ({{ $tipo->hora_inicio }} - {{ $tipo->hora_fin }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fecha</label>
                    <input type="date" name="fecha" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                           min="{{ now()->toDateString() }}" 
                           max="{{ now()->addDay()->toDateString() }}" 
                           value="{{ old('fecha', now()->toDateString()) }}"
                           required>
                    <p class="mt-2 text-sm text-gray-500">Solo puedes reservar para hoy o mañana</p>
                </div>

                <div class="flex justify-end pt-4 border-t border-gray-200">
                    <button type="submit" class="bg-indigo-600 text-black px-6 py-3 rounded-md hover:bg-grey-700 transition duration-150 ease-in-out font-medium">
                        Siguiente →
                    </button>
                </div>
            </form>
        @elseif($step === 2)
            <form method="POST" action="{{ route('reservas.store') }}" class="p-6">
                @csrf
                <input type="hidden" name="tipo_id" value="{{ $tipo->id }}">
                <input type="hidden" name="fecha" value="{{ $fecha }}">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cancha</label>
                    <select name="cancha_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
                            required>
                        <option value="">Seleccione una cancha</option>
                        @foreach($canchas as $cancha)
                            <option value="{{ $cancha->id }}">{{ $cancha->nombre }} - {{ $cancha->ubicacion }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Horario</label>
                    <select name="hora_inicio" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
                            required>
                        <option value="">Seleccione un horario</option>
                        @foreach($horarios as $h)
                            <option value="{{ $h['inicio'] }}">{{ $h['inicio'] }} - {{ $h['fin'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-md p-4 mb-6">
                    <p class="text-sm text-blue-800">
                        <strong>Resumen:</strong> {{ $tipo->nombre }} - {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}
                    </p>
                </div>

                <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                    <a href="{{ route('reservas.crear.paso1') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-md hover:bg-gray-400 transition duration-150 ease-in-out font-medium">
                        ← Atrás
                    </a>
                    <button type="submit" class="bg-green-600 text-black px-6 py-3 rounded-md hover:bg-green-700 transition duration-150 ease-in-out font-medium">
                        Confirmar Reserva ✓
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
