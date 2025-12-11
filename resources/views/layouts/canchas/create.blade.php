@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-black-900 mb-6">{{ isset($cancha->id) ? 'Editar' : 'Agregar' }} Cancha</h1>

    <div class="bg-white shadow rounded-lg">
        <form method="POST" action="{{ isset($cancha->id) ? route('canchas.update', $cancha) : route('canchas.store') }}" class="p-6">
            @csrf
            @if(isset($cancha->id)) @method('PUT') @endif

            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @include('layouts.canchas.form')

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('canchas.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-150 ease-in-out">
                    Cancelar
                </a>
                <button type="submit" class="bg-indigo-600 text-green px-4 py-2 rounded-md hover:bg-indigo-700 transition duration-150 ease-in-out">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
