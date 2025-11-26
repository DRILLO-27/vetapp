<nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">

            {{-- IZQUIERDA --}}
            <div class="flex items-center justify-start">
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar"
                        aria-controls="logo-sidebar"
                        type="button"
                        class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden
                               hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" fill-rule="evenodd"
                              d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 
                              01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 
                              01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 
                              010 1.5H2.75A.75.75 0 012 10z"/>
                    </svg>
                </button>

                <a href="/" class="flex ms-2 md:me-24">
                    <img src="{{ asset('imagenes/logo.png') }}" class="h-8 me-3" alt="Logo" />
                    <span class="self-center text-xl font-semibold sm:text-2xl">
                        VetApp
                    </span>
                </a>
            </div>

            {{-- DERECHA: MENÚ USUARIO --}}
            <div class="flex items-center space-x-4">

                <span class="text-gray-700 font-semibold">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                        Cerrar sesión
                    </button>
                </form>

            </div>

        </div>
    </div>
</nav>
