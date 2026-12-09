<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reservas</h2>
            <a href="{{ route('reservas.create') }}" class="text-sm bg-gray-800 text-white px-4 py-2 rounded-md">Nueva reserva</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 text-green-700 bg-green-100 p-3 rounded">{{ session('status') }}</div>
            @endif
            @forelse ($alojamientos as $a)
                <div class="bg-white shadow sm:rounded-lg p-6 mb-6">
                    <h3 class="font-semibold text-lg mb-3">{{ $a->nombre }} <span class="text-sm text-gray-500">({{ $a->ciudad }})</span></h3>
                    @forelse ($a->reservas as $r)
                        <div class="flex justify-between items-center py-3 border-b last:border-0">
                            <div>
                                <div class="font-medium">
                                    {{ $r->nombre_huesped }}
                                    @if ($r->tipo === 'bloqueo')
                                      <span class="ml-2 text-xs bg-gray-200 text-gray-700 px-2 py-0.5 rounded">Bloqueo</span>
                                     @endif
                                    </div>
                                <div class="text-sm text-gray-600">
                                    {{ $r->fecha_entrada->format('d/m/Y') }} → {{ $r->fecha_salida->format('d/m/Y') }}
                                    · {{ $r->origen }}
                                </div>
                            </div>
                            <form method="POST" action="{{ route('reservas.destroy', $r) }}" onsubmit="return confirm('¿Eliminar esta reserva?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm text-red-600 underline">Eliminar</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-gray-600">Sin reservas en este alojamiento.</p>
                    @endforelse
                </div>
            @empty
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <p class="text-gray-600">Aún no tienes alojamientos.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>