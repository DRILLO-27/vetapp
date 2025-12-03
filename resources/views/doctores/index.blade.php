<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Doctores') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <div class="text-gray-400 text-sm mb-1">Dashboard / Doctores</div>
                <h3 class="text-2xl font-bold text-gray-900">Directorio Médico</h3>
            </div>

            @if (session('success'))
                <div class="mb-4 p-4 text-green-700 bg-green-100 rounded-lg border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            {{-- BARRA SUPERIOR --}}
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
    
                <div class="w-full md:w-1/3">
                    <input type="text" placeholder="Buscar por nombre o especialidad..." 
                        class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm p-2.5">
                </div>

                {{-- BOTÓN NUEVO DOCTOR (Solo Admin) --}}
                @if(isset(Auth::user()->role) && in_array(Auth::user()->role, ['admin', 'Admin']))
                    <div class="flex space-x-2">
                        <a href="{{ route('doctores.create') }}"
                            style="background-color: #4F46E5; color: white;" 
                            class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-bold text-sm text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            
                            Nuevo Doctor
                        </a>
                    </div>
                @endif
            </div>

            {{-- TABLA DE DOCTORES --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            {{-- Columna Nombre ahora contendrá las acciones también --}}
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/2">Nombre</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Especialidad</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($doctores as $doctor)
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $doctor->id }}</td>
                                
                                {{-- COLUMNA NOMBRE + ACCIONES INTEGRADAS --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-between">
                                        {{-- Información del Doctor --}}
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 mr-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <div class="text-sm font-medium text-gray-900">Dr. {{ $doctor->nombre }}</div>
                                        </div>

                                        {{-- ACCIONES SIEMPRE VISIBLES (Solo para Admin) --}}
                                        @if(isset(Auth::user()->role) && in_array(Auth::user()->role, ['admin', 'Admin']))
                                            <div class="flex items-center space-x-3">
                                                {{-- Botón Editar --}}
                                                <a href="{{ route('doctores.edit', $doctor) }}" 
                                                   class="text-gray-400 hover:text-indigo-600 transition-colors" title="Editar">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                    </svg>
                                                </a>
                                                
                                                {{-- Botón Eliminar --}}
                                                <form action="{{ route('doctores.destroy', $doctor) }}" method="POST" onsubmit="return confirm('¿Estás seguro?');" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors" title="Eliminar">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800 border border-indigo-200">
                                        {{ $doctor->especialidad }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 text-gray-600">
                {{ $doctores->links() }}
            </div>
        </div>
    </div>
</x-app-layout>