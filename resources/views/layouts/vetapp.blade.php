<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VetApp - Dashboard</title>
    
    <!-- Tailwind CSS (via CDN for preview purposes) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        /* Custom scrollbar for sidebar aesthetics */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        ::-webkit-scrollbar-thumb {
            background: #d1d5db; 
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #9ca3af; 
        }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-900">

    <!-- ========================================== -->
    <!-- NAVBAR (from navigation.blade.php)         -->
    <!-- ========================================== -->
    <nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200">
        <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">

                <!-- IZQUIERDA -->
                <div class="flex items-center justify-start">
                    <!-- Mobile Menu Button -->
                    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar"
                            aria-controls="logo-sidebar"
                            type="button"
                            onclick="document.getElementById('logo-sidebar').classList.toggle('-translate-x-full')"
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

                    <!-- Logo -->
                    <a href="#" class="flex ms-2 md:me-24 items-center gap-2">
                        <!-- Placeholder Logo Icon since we don't have the image asset -->
                        <div class="bg-indigo-600 text-white p-1 rounded-md">
                            <i class="fa-solid fa-shield-dog text-xl"></i>
                        </div>
                        <span class="self-center text-xl font-semibold sm:text-2xl text-gray-800">
                            VetApp
                        </span>
                    </a>
                </div>

                <!-- DERECHA: MENÚ USUARIO -->
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700 font-semibold hidden sm:inline-block">
                        Veta <!-- Mock User Name -->
                    </span>

                    <button class="px-4 py-2 bg-red-500 text-white text-sm font-medium rounded-lg hover:bg-red-600 transition-colors shadow-sm">
                        Cerrar sesión
                    </button>
                </div>

            </div>
        </div>
    </nav>

    <!-- ========================================== -->
    <!-- MAIN CONTAINER (from vetapp.blade.php)     -->
    <!-- ========================================== -->
    <div class="pt-16 flex min-h-screen">

        <!-- ========================================== -->
        <!-- SIDEBAR (from sidebar.blade.php)           -->
        <!-- ========================================== -->
        <aside id="logo-sidebar"
            class="fixed top-16 left-0 z-40 w-72 h-screen transition-transform -translate-x-full sm:translate-x-0
                   bg-white border-r border-gray-200">

            <div class="h-full px-4 py-6 overflow-y-auto bg-white">
                <ul class="space-y-3 font-medium">
                    
                    <!-- Dashboard Link -->
                    <li>
                        <a href="#"
                           class="flex items-center p-3.5 rounded-xl group transition-all duration-200 bg-gray-100 text-gray-900 font-bold shadow-sm">
                            <i class="fa-solid fa-gauge-high w-6 text-xl text-center transition-colors text-gray-800"></i>
                            <span class="ms-4 text-base">Dashboard</span>
                        </a>
                    </li>

                    <!-- Header GESTIÓN -->
                    <li>
                        <div class="px-2 mt-8 mb-3 text-xs font-bold text-gray-400 uppercase tracking-widest">
                            GESTIÓN
                        </div>
                    </li>

                    <!-- Mascotas Link -->
                    <li>
                        <a href="{{ route('mascotas.index') }}"
   class="flex items-center p-3.5 rounded-xl group transition-all duration-200 text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm">
    <i class="fa-solid fa-paw w-6 text-xl text-center transition-colors text-gray-400 group-hover:text-gray-600"></i>
    <span class="ms-4 text-base">Mascotas</span>
</a>

                    </li>

                    <!-- Doctores Link -->
                    <li>
                        <a href="{{ route('doctores.index') }}"
   class="flex items-center p-3.5 rounded-xl group transition-all duration-200 text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm">
    <i class="fa-solid fa-user-doctor w-6 text-xl text-center transition-colors text-gray-400 group-hover:text-gray-600"></i>
    <span class="ms-4 text-base">Doctores</span>
</a>

                    </li>

                    <!-- Citas Link -->
                    <li>
                        <a href="{{ route('citas.index') }}"
   class="flex items-center p-3.5 rounded-xl group transition-all duration-200 text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm">
    <i class="fa-solid fa-calendar-check w-6 text-xl text-center transition-colors text-gray-400 group-hover:text-gray-600"></i>
    <span class="ms-4 text-base">Citas</span>
</a>

                    </li>

                </ul>
            </div>
        </aside>

        <!-- ========================================== -->
        <!-- MAIN CONTENT (yield content)               -->
        <!-- ========================================== -->
        <main class="flex-1 p-8 sm:ml-72">
            
            <!-- Dashboard Header -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-800">Panel de administración de VetApp.</h1>
                <p class="text-gray-500 mt-1">Bienvenido de nuevo, aquí tienes el resumen de tu clínica.</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Card 1: Mascotas -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Mascotas</p>
                            <h3 class="mt-2 text-3xl font-bold text-gray-800">124</h3>
                            <p class="text-sm text-gray-500 mt-1">Pacientes registrados</p>
                        </div>
                        <div class="p-3 bg-indigo-50 rounded-lg text-indigo-600">
                            <i class="fa-solid fa-paw text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Doctores -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Doctores</p>
                            <h3 class="mt-2 text-3xl font-bold text-gray-800">0</h3>
                            <p class="text-sm text-gray-500 mt-1">Equipo médico activo</p>
                        </div>
                        <div class="p-3 bg-green-50 rounded-lg text-green-600">
                            <i class="fa-solid fa-user-doctor text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Citas -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Citas</p>
                            <h3 class="mt-2 text-3xl font-bold text-gray-800">0</h3>
                            <p class="text-sm text-gray-500 mt-1">Programadas este mes</p>
                        </div>
                        <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                            <i class="fa-solid fa-calendar-check text-xl"></i>
                        </div>
                    </div>
                </div>

            </div>

        </main>

    </div>

</body>
</html>