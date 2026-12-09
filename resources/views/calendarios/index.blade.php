<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Calendarios de {{ $alojamiento->nombre }}</h2>
            <a href="{{ route('alojamientos.index') }}" class="text-sm text-gray-600 underline">Volver</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 text-green-700 bg-green-100 p-3 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6 mb-6">
                @forelse ($calendarios as $c)
                    <div class="flex justify-between items-center py-3 border-b last:border-0">
                        <div>
                            <div class="font-semibold">{{ ucfirst($c->plataforma) }}</div>
                            <div class="text-sm text-gray-600">{{ parse_url($c->url, PHP_URL_HOST) }}</div>
                        </div>
                        <form method="POST" action="{{ route('calendarios.destroy', $c) }}" onsubmit="return confirm('¿Eliminar este calendario?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm text-red-600 underline">Eliminar</button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-600">Este alojamiento aún no tiene calendarios.</p>
                @endforelse

                @if ($calendarios->isNotEmpty())
                    <form method="POST" action="{{ route('alojamientos.importar', $alojamiento) }}" class="mt-4">
                        @csrf
                        <x-primary-button>Importar ahora</x-primary-button>
                    </form>
                @endif
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Añadir calendario</h3>
                <form method="POST" action="{{ route('alojamientos.calendarios.store', $alojamiento) }}">
                    @csrf
                    <div>
                        <x-input-label for="plataforma" value="Plataforma" />
                        <select id="plataforma" name="plataforma" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="airbnb" @selected(old('plataforma') === 'airbnb')>Airbnb</option>
                            <option value="booking" @selected(old('plataforma') === 'booking')>Booking</option>
                            <option value="otro" @selected(old('plataforma') === 'otro')>Otro</option>
                        </select>
                        <x-input-error :messages="$errors->get('plataforma')" class="mt-2" />
                    </div>
                    <div class="mt-4">
                        <x-input-label for="url" value="URL del calendario iCal" />
                        <x-text-input id="url" name="url" type="url" class="mt-1 block w-full" :value="old('url')" required />
                        <x-input-error :messages="$errors->get('url')" class="mt-2" />
                    </div>
                    <div class="mt-6">
                        <x-primary-button>Añadir</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>