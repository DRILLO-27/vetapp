@php
$links = [
    [
        'name' => 'Dashboard',
        'icon' => 'fa-solid fa-gauge-high',
        'href' => route('dashboard'),
        'active' => request()->routeIs('dashboard'),
    ],
    ['header' => 'GESTIÓN'],
    [
        'name' => 'Mascotas',
        'icon' => 'fa-solid fa-paw',
        'href' => route('mascotas.index'),
        'active' => request()->routeIs('mascotas.*'),
    ],
    [
        'name' => 'Doctores',
        'icon' => 'fa-solid fa-user-doctor',
        'href' => route('doctores.index'),
        'active' => request()->routeIs('doctores.*'),
    ],
    [
        'name' => 'Citas',
        'icon' => 'fa-solid fa-calendar-check',
        'href' => route('citas.index'),
        'active' => request()->routeIs('citas.*'),
    ],
];
@endphp

{{-- CAMBIO CLAVE: w-72 (288px) en lugar de w-64 --}}
<aside id="logo-sidebar"
    class="fixed top-16 left-0 z-40 w-72 h-screen transition-transform -translate-x-full sm:translate-x-0
           bg-white border-r border-gray-200">

    <div class="h-full px-4 py-6 overflow-y-auto bg-white">
        
        <ul class="space-y-3 font-medium">
            @foreach ($links as $link)
                <li>
                    @isset($link['header'])
                        {{-- Header espaciado --}}
                        <div class="px-2 mt-8 mb-3 text-xs font-bold text-gray-400 uppercase tracking-widest">
                            {{ $link['header'] }}
                        </div>
                    @else
                        {{-- Enlace grande y cómodo --}}
                        <a href="{{ $link['href'] }}"
                           class="flex items-center p-3.5 rounded-xl group transition-all duration-200
                           {{ $link['active'] 
                              ? 'bg-gray-100 text-gray-900 font-bold shadow-sm' 
                              : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm' 
                           }}">
                            
                            <i class="{{ $link['icon'] }} w-6 text-xl text-center transition-colors
                               {{ $link['active'] ? 'text-gray-800' : 'text-gray-400 group-hover:text-gray-600' }}">
                            </i>
                            
                            <span class="ms-4 text-base">{{ $link['name'] }}</span>
                        </a>
                    @endisset
                </li>
            @endforeach
        </ul>
        
    </div>
</aside>    