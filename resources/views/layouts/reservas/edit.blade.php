@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Editar Reserva</h1>

    <div class="bg-white shadow rounded-lg">
        <form method="POST" action="{{ route('reservas.update', $reserva) }}" class="p-6">
            @csrf 
            @method('PUT')

            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @include('layouts.reservas.form', ['reserva' => $reserva])

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('reservas.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-150 ease-in-out">
                    Cancelar
                </a>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition duration-150 ease-in-out">
                    Actualizar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
