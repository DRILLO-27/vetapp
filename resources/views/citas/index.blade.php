<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-gray-800">
            Citas
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-end mb-4">
                <a href="{{ route('citas.create') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Nueva Cita
                </a>
            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left">Mascota</th>
                            <th class="px-6 py-3 text-left">Doctor</th>
                            <th class="px-6 py-3 text-left">Fecha y Hora</th>
                            <th class="px-6 py-3 text-left">Estado</th>
                            <th class="px-6 py-3 text-left">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($citas as $cita)
                            <tr class="border-t">
                                <td class="px-6 py-3">{{ $cita->mascota->nombre }}</td>
                                <td class="px-6 py-3">{{ $cita->doctor->nombre }}</td>
                                <td class="px-6 py-3">{{ $cita->fecha_hora }}</td>
                                <td class="px-6 py-3">
                                    <span class="px-2 py-1 rounded text-white
                                        @if ($cita->estado == 'pendiente') bg-yellow-500
                                        @elseif ($cita->estado == 'completada') bg-green-600
                                        @else bg-red-600 @endif">
                                        {{ ucfirst($cita->estado) }}
                                    </span>
                                </td>

                                <td class="px-6 py-3 flex gap-2">
                                    <a href="{{ route('citas.edit', $cita) }}"
                                        class="text-blue-600 hover:underline">Editar</a>

                                    <form action="{{ route('citas.destroy', $cita) }}"
                                          method="POST" onsubmit="return confirm('¿Eliminar cita?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $citas->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
