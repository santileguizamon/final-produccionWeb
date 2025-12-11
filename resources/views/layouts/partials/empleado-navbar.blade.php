<nav class="bg-blue-600 shadow-lg" x-data="{ mobileMenuOpen: false, userMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Left: Dashboard title -->
            <div class="flex items-center">
                <a href="{{ route('empleado.dashboard') }}" class="text-lg font-bold text-blue hover:text-blue-100 transition duration-150">
                    Dashboard Empleado
                </a>
            </div>

            <!-- Center: Navigation links -->
            <div class="flex-1 flex items-center justify-center">
                <div class="hidden sm:flex sm:space-x-12">
                    <a href="{{ route('canchas.index') }}" class="px-4 py-2 text-sm font-medium text-black hover:text-blue-100 transition duration-150">
                        Canchas
                    </a>
                    <a href="{{ route('reservas.index') }}" class="px-4 py-2 text-sm font-medium text-black hover:text-blue-100 transition duration-150">
                        Reservas
                    </a>
                    <a href="{{ route('usuarios.index') }}" class="px-4 py-2 text-sm font-medium text-black hover:text-blue-100 transition duration-150">
                        Usuarios
                    </a>
                </div>
            </div>

            <!-- Right: User menu & Logout -->
            <div class="flex items-center">
                <div class="hidden sm:flex sm:items-center">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-white hover:bg-gray-100 text-blue-600 font-medium text-sm rounded-md transition duration-150">
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="sm:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:bg-blue-700 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': mobileMenuOpen, 'inline-flex': !mobileMenuOpen }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !mobileMenuOpen, 'inline-flex': mobileMenuOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" x-transition class="sm:hidden bg-blue-700 border-t border-blue-800">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('canchas.index') }}" class="block pl-3 pr-4 py-2 text-base font-medium text-white hover:bg-blue-600">
                Canchas
            </a>
            <a href="{{ route('reservas.index') }}" class="block pl-3 pr-4 py-2 text-base font-medium text-white hover:bg-blue-600">
                Reservas
            </a>
        </div>
        <div class="pt-4 pb-3 border-t border-blue-800">
            <div class="px-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 text-base font-medium text-white hover:bg-blue-600 rounded-md">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
