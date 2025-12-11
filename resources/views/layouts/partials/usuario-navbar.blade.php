<nav class="bg-red-600 shadow-lg border-b border-red-700" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Left: App name/logo -->
            <div class="flex items-center">
                <a href="{{ route('usuario.dashboard') }}" class="text-lg font-bold text-white hover:text-red-100 transition duration-150">
                    Reserva Canchas
                </a>
            </div>

            <!-- Center: Navigation links -->
            <div class="flex-1 flex items-center justify-center">
                <div class="hidden sm:flex sm:space-x-16">
                    <a href="{{ route('reservas.index') }}" class="px-4 py-2 text-sm font-medium text-white hover:text-red-100 transition duration-150">
                        Mis Reservas
                    </a>
                    <a href="{{ route('reservas.crear.paso1') }}" class="px-4 py-2 text-sm font-medium text-white hover:text-red-100 transition duration-150">
                        Realizar una Reserva
                    </a>
                </div>
            </div>

            <!-- Right: Logout Button -->
            <div class="flex items-center">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-white hover:bg-gray-100 text-red-600 font-medium text-sm rounded-md transition duration-150">
                        Cerrar Sesión
                    </button>
                </form>
            </div>

            <!-- Mobile menu button -->
            <div class="sm:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:bg-red-700 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': mobileMenuOpen, 'inline-flex': !mobileMenuOpen }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !mobileMenuOpen, 'inline-flex': mobileMenuOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" x-transition class="sm:hidden bg-red-700 border-t border-red-800">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('reservas.index') }}" class="block pl-3 pr-4 py-2 text-base font-medium text-white hover:bg-red-600">
                Mis Reservas
            </a>
            <a href="{{ route('reservas.crear.paso1') }}" class="block pl-3 pr-4 py-2 text-base font-medium text-white hover:bg-red-600">
                Realizar una Reserva
            </a>
        </div>
        <div class="pt-4 pb-3 border-t border-red-800">
            <div class="px-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 text-base font-medium text-white hover:bg-red-600 rounded-md">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
