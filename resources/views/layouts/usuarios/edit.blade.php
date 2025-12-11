@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6 sm:p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Editar Usuario</h1>
            
            @if($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-800 border border-red-200">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('usuarios.update', $usuario->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Nombre</label>
                    <input type="text" name="name" value="{{ old('name', $usuario->name) }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Email</label>
                    <input type="email" name="email" value="{{ old('email', $usuario->email) }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Rol</label>
                    <select name="role" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
                        <option value="">Seleccionar rol</option>
                        <option value="usuario" @if($usuario->role === 'usuario') selected @endif>Usuario</option>
                        <option value="empleado" @if($usuario->role === 'empleado') selected @endif>Empleado</option>
                        <option value="admin" @if($usuario->role === 'admin') selected @endif>Admin</option>
                    </select>
                </div>

                <div class="flex gap-4 justify-end pt-4 border-t border-gray-200">
                    <a href="{{ route('usuarios.index') }}" class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition duration-150 font-medium">
                        Cancelar
                    </a>
                    <button type="submit" style="background-color: #4f46e5; color: white;" class="px-6 py-3 rounded-lg hover:opacity-90 transition duration-150 font-medium">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection