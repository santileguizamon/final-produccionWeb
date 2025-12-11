<nav class="bg-white shadow-lg border-b border-gray-200" x-data="{ mobileMenuOpen: false, userMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Left: reserved for potential left links (kept empty to center title) -->
            <div class="flex-1 flex items-center">
                <div class="hidden sm:flex sm:space-x-8">
                    @auth
                        @if(Auth::user()->role === 'usuario')
                            <a href="{{ route('reservas.index') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-500 hover:text-gray-700 transition duration-150">
                                Mis Reservas
                            </a>
                        @elseif(Auth::user()->role === 'empleado' || Auth::user()->role === 'admin')
                            <a href="{{ route('canchas.index') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-500 hover:text-gray-700 transition duration-150">
                                Administrar canchas
                            </a>
                            <a href="{{ route('reservas.index') }}" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-500 hover:text-gray-700 transition duration-150">
                                Ver Reservas
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Center: App name/logo -->
            <div class="flex-1 flex items-center justify-center">
                <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-600">
                    Reserva Canchas
                </a>
            </div>

            <!-- Right: auth actions (logout or login/register) -->
            <div class="flex-1 flex items-center justify-end">
                <div class="hidden sm:flex sm:items-center sm:space-x-3">
                    @guest
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 px-4 py-2 rounded-md text-sm font-medium transition duration-150 whitespace-nowrap">
                            Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" class="inline-block bg-gray-600 hover:bg-indigo-700 text-blue font-medium px-4 py-2 rounded-md text-sm transition duration-150 whitespace-nowrap shadow-md hover:shadow-lg border border-grey-700">
                            Registrarse
                        </a>
                    @else
                        {{-- Show simple logout button on the right --}}
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-md text-sm">Cerrar Sesión</button>
                        </form>
                    @endguest
                </div>
            </div>

            <div class="sm:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': mobileMenuOpen, 'inline-flex': !mobileMenuOpen }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !mobileMenuOpen, 'inline-flex': mobileMenuOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" x-transition class="sm:hidden border-t border-gray-200">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                @if(Auth::user()->role === 'usuario')
                    <a href="{{ route('reservas.index') }}" class="block pl-3 pr-4 py-2 border-l-4 border-indigo-500 text-base font-medium text-indigo-700 bg-indigo-50">
                        Mis Reservas
                    </a>
                @elseif(Auth::user()->role === 'empleado' || Auth::user()->role === 'admin')
                    <a href="{{ route('canchas.index') }}" class="block pl-3 pr-4 py-2 border-l-4 border-indigo-500 text-base font-medium text-indigo-700 bg-indigo-50">
                        Canchas
                    </a>
                    <a href="{{ route('reservas.index') }}" class="block pl-3 pr-4 py-2 border-l-4 border-indigo-500 text-base font-medium text-indigo-700 bg-indigo-50">
                        Reservas
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">
                    Iniciar Sesión
                </a>
                <a href="{{ route('register') }}" class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">
                    Registrarse
                </a>
            @endauth
        </div>
        @auth
        <div class="pt-4 pb-3 border-t border-gray-200">
            <div class="px-4">
                <div class="text-base font-medium text-gray-800">{{ Auth::user()->name }}</div>
                <div class="text-sm font-medium text-gray-500">{{ ucfirst(Auth::user()->role) }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
        @endauth
    </div>
</nav>
