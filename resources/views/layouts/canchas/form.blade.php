<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
    <input type="text" name="nombre" value="{{ old('nombre', $cancha->nombre ?? '') }}" 
           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
           required>
    @error('nombre')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Cancha</label>
    <select name="tipo_id" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
            required>
        <option value="">Seleccione un tipo</option>
        @foreach($tipos as $tipo)
            <option value="{{ $tipo->id }}" {{ old('tipo_id', $cancha->tipo_id ?? '') == $tipo->id ? 'selected' : '' }}>
                {{ $tipo->nombre }} ({{ $tipo->hora_inicio }} - {{ $tipo->hora_fin }})
            </option>
        @endforeach
    </select>
    @error('tipo_id')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Ubicación</label>
    <input type="text" name="ubicacion" value="{{ old('ubicacion', $cancha->ubicacion ?? '') }}" 
           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" 
           required>
    @error('ubicacion')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
    <select name="estado" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
        <option value="activa" {{ old('estado', $cancha->estado ?? 'activa') === 'activa' ? 'selected' : '' }}>Activa</option>
        <option value="inactiva" {{ old('estado', $cancha->estado ?? 'activa') === 'inactiva' ? 'selected' : '' }}>Inactiva</option>
    </select>
    @error('estado')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
