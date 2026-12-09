<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Alojamientos</h2>
            <a href="{{ route('alojamientos.create') }}" class="text-sm bg-gray-800 text-white px-4 py-2 rounded-md">Nuevo alojamiento</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 text-green-700 bg-green-100 p-3 rounded">{{ session('status') }}</div>
            @endif
            <div class="bg-white shadow sm:rounded-lg p-6">
                @forelse ($alojamientos as $a)
                    <div class="flex justify-between items-center py-3 border-b last:border-0">
                        <div>
                            <div class="font-semibold">{{ $a->nombre }}</div>
                            <div class="text-sm text-gray-600">{{ $a->direccion }} {{ $a->ciudad }}</div>
                        </div>
                        <div class="flex items-center gap-4">
                           <a href="{{ route('alojamientos.calendarios.index', $a) }}" class="text-sm text-gray-700 underline">Calendarios</a>
                            @if ($a->calendarios->isNotEmpty())
                         <form method="POST" action="{{ route('alojamientos.importar', $a) }}">
                           @csrf
                         <button class="text-sm text-green-700 underline">Importar</button>
                        </form>
                            @endif
                            <a href="{{ route('alojamientos.edit', $a) }}" class="text-sm text-indigo-600 underline">Editar</a>
                            <form method="POST" action="{{ route('alojamientos.destroy', $a) }}" onsubmit="return confirm('¿Eliminar este alojamiento?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm text-red-600 underline">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600">Aún no tienes alojamientos.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>