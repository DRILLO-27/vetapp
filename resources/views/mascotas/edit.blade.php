<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-gray-800">
            Editar Mascota
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <form method="POST" action="{{ route('mascotas.update', $mascota) }}"
                class="bg-white p-6 rounded shadow">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Nombre</label>
                    <input type="text" name="nombre" value="{{ $mascota->nombre }}"
                        class="w-full border-gray-300 rounded" required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Especie</label>
                    <input type="text" name="especie" value="{{ $mascota->especie }}"
                        class="w-full border-gray-300 rounded" required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Raza</label>
                    <input type="text" name="raza" value="{{ $mascota->raza }}"
                        class="w-full border-gray-300 rounded">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Fecha de Nacimiento</label>
                    <input type="date" name="fecha_nacimiento" value="{{ $mascota->fecha_nacimiento }}"
                        class="w-full border-gray-300 rounded">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Dueño</label>
                    <select name="owner_id" class="w-full border-gray-300 rounded">
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}"
                                @if ($owner->id == $mascota->owner_id) selected @endif>
                                {{ $owner->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('mascotas.index') }}"
                        class="px-4 py-2 bg-gray-500 text-white rounded">Cancelar</a>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Actualizar
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
