<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-gray-800">
            Crear Cita
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <form method="POST" action="{{ route('citas.store') }}"
                  class="bg-white p-6 rounded shadow">
                @csrf

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Mascota</label>
                    <select name="mascota_id" class="w-full border-gray-300 rounded">
                        @foreach($mascotas as $mascota)
                            <option value="{{ $mascota->id }}">{{ $mascota->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Doctor</label>
                    <select name="doctor_id" class="w-full border-gray-300 rounded">
                        @foreach($doctores as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Fecha y Hora</label>
                    <input type="datetime-local" name="fecha_hora"
                        class="w-full border-gray-300 rounded" required>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('citas.index') }}"
                        class="px-4 py-2 bg-gray-500 text-white rounded">Cancelar</a>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Guardar
                    </button>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
