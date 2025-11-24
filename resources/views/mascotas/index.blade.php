<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-gray-800">
            Mascotas
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 text-green-700 bg-green-100 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-end mb-4">
                <a href="{{ route('mascotas.create') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Nueva Mascota
                </a>
            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left">Nombre</th>
                            <th class="px-6 py-3 text-left">Especie</th>
                            <th class="px-6 py-3 text-left">Dueño</th>
                            <th class="px-6 py-3 text-left">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mascotas as $mascota)
                            <tr class="border-t">
                                <td class="px-6 py-3">{{ $mascota->nombre }}</td>
                                <td class="px-6 py-3">{{ $mascota->especie }}</td>
                                <td class="px-6 py-3">{{ $mascota->owner->name }}</td>
                                <td class="px-6 py-3 flex gap-2">

                                    <a href="{{ route('mascotas.edit', $mascota) }}"
                                        class="text-blue-600 hover:underline">Editar</a>

                                    <form action="{{ route('mascotas.destroy', $mascota) }}" method="POST"
                                        onsubmit="return confirm('¿Eliminar mascota?')">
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
                {{ $mascotas->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
