<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-gray-800">
            Editar Doctor
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <form method="POST" action="{{ route('doctores.update', $doctor) }}"
                class="bg-white p-6 rounded shadow">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Nombre</label>
                    <input type="text" name="nombre" value="{{ $doctor->nombre }}"
                        class="w-full border-gray-300 rounded" required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Especialidad</label>
                    <input type="text" name="especialidad" value="{{ $doctor->especialidad }}"
                        class="w-full border-gray-300 rounded">
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('doctores.index') }}"
                        class="px-4 py-2 bg-gray-500 text-white rounded">Cancelar</a>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Actualizar
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
