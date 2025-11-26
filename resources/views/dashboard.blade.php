@extends('layouts.vetapp')

@section('content')

    {{-- 1. BREADCRUMBS (La ruta de arriba) --}}
    <nav class="flex mb-4 text-gray-500 text-sm" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="#" class="hover:text-gray-900">Dashboard</a>
            </li>
            <li>
                <div class="flex items-center">
                    <span class="mx-2">/</span>
                    <span class="text-gray-400">Main</span>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <span class="mx-2">/</span>
                    <span class="font-medium text-gray-900">Resumen Veterinaria</span>
                </div>
            </li>
        </ol>
    </nav>

    {{-- 2. TÍTULO PRINCIPAL (Como "Verstappen" en tu foto) --}}
    <h1 class="mb-2 text-3xl font-bold text-gray-900">
        Hola, Lord DRILLO 👋
    </h1>
    <p class="mb-8 text-gray-600 text-lg">
        Bienvenido al panel de administración de VetApp.
    </p>

    {{-- 3. TARJETAS DE DATOS (Estilo minimalista blanco) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Tarjeta 1 --}}
        <div class="p-6 bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-700">Mascotas</h3>
                <span class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                    <i class="fa-solid fa-paw"></i>
                </span>
            </div>
            <p class="text-4xl font-bold text-gray-900">{{ $totalMascotas ?? 0 }}</p>
            <p class="text-sm text-gray-500 mt-2">Pacientes registrados</p>
        </div>

        {{-- Tarjeta 2 --}}
        <div class="p-6 bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-700">Doctores</h3>
                <span class="p-2 bg-green-50 text-green-600 rounded-lg">
                    <i class="fa-solid fa-user-doctor"></i>
                </span>
            </div>
            <p class="text-4xl font-bold text-gray-900">{{ $totalDoctores ?? 0 }}</p>
            <p class="text-sm text-gray-500 mt-2">Equipo médico activo</p>
        </div>

        {{-- Tarjeta 3 --}}
        <div class="p-6 bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-700">Citas</h3>
                <span class="p-2 bg-purple-50 text-purple-600 rounded-lg">
                    <i class="fa-solid fa-calendar-check"></i>
                </span>
            </div>
            <p class="text-4xl font-bold text-gray-900">{{ $totalCitas ?? 0 }}</p>
            <p class="text-sm text-gray-500 mt-2">Programadas este mes</p>
        </div>

    </div>

@endsection