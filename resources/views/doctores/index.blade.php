<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-gray-800">
            Doctores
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
                <a href="{{ route('doctores.create') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Nuevo Doctor
                </a>
            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left">Nombre</th>
                            <th class="px-6 py-3 text-left">Especialidad</th>
                            <th class="px-6 py-3 text-left">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($doctores as $doctor)
                            <tr class="border-t">
                                <td class="px-6 py-3">{{ $doctor->nombre }}</td>
                                <td class="px-6 py-3">{{ $doctor->especialidad }}</td>
                                <td class="px-6 py-3 flex gap-2">

                                    <a href="{{ route('doctores.edit', $doctor) }}"
                                        class="text-blue-600 hover:underline">Editar</a>

                                    <form action="{{ route('doctores.destroy', $doctor) }}" method="POST"
                                        onsubmit="return confirm('¿Eliminar doctor?')">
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
                {{ $doctores->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
