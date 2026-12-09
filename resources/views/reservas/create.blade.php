<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nueva reserva</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                @if ($alojamientos->isEmpty())
                    <p class="text-gray-600">Primero tienes que crear un alojamiento.</p>
                    <a href="{{ route('alojamientos.create') }}" class="text-sm text-indigo-600 underline">Crear alojamiento</a>
                @else
                    <form method="POST" action="{{ route('reservas.store') }}">
                        @csrf
                        <div>
                            <x-input-label for="alojamiento_id" value="Alojamiento" />
                            <select id="alojamiento_id" name="alojamiento_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                @foreach ($alojamientos as $a)
                                    <option value="{{ $a->id }}" @selected(old('alojamiento_id') == $a->id)>{{ $a->nombre }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('alojamiento_id')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="nombre_huesped" value="Nombre del huésped" />
                            <x-text-input id="nombre_huesped" name="nombre_huesped" type="text" class="mt-1 block w-full" :value="old('nombre_huesped')" required />
                            <x-input-error :messages="$errors->get('nombre_huesped')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="fecha_entrada" value="Fecha de entrada" />
                            <x-text-input id="fecha_entrada" name="fecha_entrada" type="date" class="mt-1 block w-full" :value="old('fecha_entrada')" required />
                            <x-input-error :messages="$errors->get('fecha_entrada')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="fecha_salida" value="Fecha de salida" />
                            <x-text-input id="fecha_salida" name="fecha_salida" type="date" class="mt-1 block w-full" :value="old('fecha_salida')" required />
                            <x-input-error :messages="$errors->get('fecha_salida')" class="mt-2" />
                        </div>
                        <div class="mt-6">
                            <x-primary-button>Guardar</x-primary-button>
                            <a href="{{ route('reservas.index') }}" class="ml-3 text-sm text-gray-600 underline">Cancelar</a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>