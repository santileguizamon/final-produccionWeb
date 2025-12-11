<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Reserva Canchas') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 flex flex-col">
            @include('layouts.navbar')

            <!-- Hero Section con imagen de fondo -->
            <main class="relative flex-1 flex items-center justify-center overflow-hidden">
                <!-- Imagen de fondo -->
                <div class="absolute inset-0 z-0">
                    <img 
                        src="https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                        alt="Canchas deportivas" 
                        class="w-full h-full object-cover"
                        onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'1200\' height=\'800\'%3E%3Crect fill=\'%23e5e7eb\' width=\'1200\' height=\'800\'/%3E%3Ctext fill=\'%239ca3af\' font-family=\'sans-serif\' font-size=\'24\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dominant-baseline=\'middle\'%3ECanchas Deportivas%3C/text%3E%3C/svg%3E'"
                    >
                    <!-- Overlay oscuro para mejor legibilidad -->
                    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                </div>

                <!-- Contenido centrado -->
                <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                  
                    
                    <!-- Descripción -->
                    <p class="text-xl md:text-2xl mb-8 drop-shadow-lg max-w-2xl mx-auto leading-relaxed font-semibold" style="color:rgb(174, 69, 31);">
                        Reserva tu cancha favorita de forma rápida y sencilla. 
                        Gestiona tus reservas, consulta disponibilidad y disfruta del deporte.
                    </p>

                    <!-- Botones de acción -->
                    @auth
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                            @if(Auth::user()->role === 'usuario')
                                <a 
                                    href="{{ route('reservas.crear.paso1') }}" 
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-8 py-3 rounded-lg shadow-lg transition duration-300 transform hover:scale-105"
                                >
                                    Reservar Cancha
                                </a>
                                <a 
                                    href="{{ route('reservas.index') }}" 
                                    class="bg-white hover:bg-gray-100 text-indigo-600 font-semibold px-8 py-3 rounded-lg shadow-lg transition duration-300 transform hover:scale-105"
                                >
                                    Mis Reservas
                                </a>
                            @elseif(Auth::user()->role === 'empleado' || Auth::user()->role === 'admin')
                                <a 
                                    href="{{ route('reservas.index') }}" 
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-8 py-3 rounded-lg shadow-lg transition duration-300 transform hover:scale-105"
                                >
                                    Ver Reservas
                                </a>
                                <a 
                                    href="{{ route('canchas.index') }}" 
                                    class="bg-white hover:bg-gray-100 text-indigo-600 font-semibold px-8 py-3 rounded-lg shadow-lg transition duration-300 transform hover:scale-105"
                                >
                                    Gestionar Canchas
                                </a>
                            @endif
                    </div>
                    @endauth
                </div>
            </main>

            @include('layouts.footer')
        </div>
    </body>
</html>
