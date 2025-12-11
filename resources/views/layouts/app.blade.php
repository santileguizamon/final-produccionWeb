<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            {{-- Include navbar based on authenticated user's role to avoid duplicates --}}
            @if(Auth::check() && Auth::user()->role === 'admin')
                @include('layouts.partials.admin-navbar')
            @elseif(Auth::check() && Auth::user()->role === 'empleado')
                @include('layouts.partials.empleado-navbar')
            @elseif(Auth::check() && Auth::user()->role === 'usuario')
                @include('layouts.partials.usuario-navbar')
            @else
                @include('layouts.navbar')
            @endif

            <!-- Page Content -->
            <main>
                @yield('content')
            </main>
        </div>
        @include('layouts.footer')
    </body>
</html>
