<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Cancha</label>
    <select name="cancha_id" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
            required>
        <option value="">Seleccione una cancha</option>
        @foreach($canchas as $cancha)
            <option value="{{ $cancha->id }}" {{ old('cancha_id', $reserva->cancha_id ?? '') == $cancha->id ? 'selected' : '' }}>
                {{ $cancha->nombre }} - {{ $cancha->ubicacion }}
            </option>
        @endforeach
    </select>
    @error('cancha_id')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
    <input type="date" name="fecha" 
           value="{{ old('fecha', $reserva->fecha ?? '') }}" 
           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
           required>
    @error('fecha')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Hora Inicio</label>
    <input type="time" name="hora_inicio" 
           value="{{ old('hora_inicio', $reserva->hora_inicio ?? '') }}" 
           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
           required>
    @error('hora_inicio')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Hora Fin</label>
    <input type="time" name="hora_fin" 
           value="{{ old('hora_fin', $reserva->hora_fin ?? '') }}" 
           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
           required>
    @error('hora_fin')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
