<nav class="bg-black shadow-lg" x-data="{ mobileMenuOpen: false, userMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center h-16">
            <!-- Left: Title -->
            <div class="flex-1">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold text-red">
                    Panel de administrador
                </a>
            </div>

            <!-- Center: Nav links -->
            <div class="flex-1 flex justify-center">
                <div class="hidden sm:flex sm:space-x-8">
                    <a href="{{ route('canchas.index') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-300 hover:text-white transition duration-150">
                        Canchas
                    </a>
                    <a href="{{ route('reservas.index') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-300 hover:text-white transition duration-150">
                        Reservas
                    </a>
                    <a href="{{ route('usuarios.index') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-300 hover:text-white transition duration-150">
                        Usuarios
                    </a>
                </div>
            </div>

            <!-- Right: Logout -->
            <div class="flex-1 flex justify-end">
                <div class="hidden sm:flex sm:items-center">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md text-sm">Cerrar Sesión</button>
                    </form>
                </div>
                <div class="sm:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-white hover:bg-gray-800 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': mobileMenuOpen, 'inline-flex': !mobileMenuOpen }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !mobileMenuOpen, 'inline-flex': mobileMenuOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" x-transition class="sm:hidden border-t border-gray-800">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('canchas.index') }}" class="block pl-3 pr-4 py-2 border-l-4 border-white text-base font-medium text-white bg-gray-800">
                Canchas
            </a>
            <a href="{{ route('reservas.index') }}" class="block pl-3 pr-4 py-2 border-l-4 border-white text-base font-medium text-white bg-gray-800">
                Reservas
            </a>
            <a href="{{ route('usuarios.index') }}" class="block pl-3 pr-4 py-2 border-l-4 border-white text-base font-medium text-white bg-gray-800">
                Usuarios
            </a>
        </div>
        <div class="pt-4 pb-3 border-t border-gray-800">
            <div class="px-4">
                <div class="text-base font-medium text-white">{{ Auth::user()->name }}</div>
                <div class="text-sm font-medium text-gray-300">Administrador</div>
            </div>
            <div class="mt-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left pl-3 pr-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-gray-800">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
