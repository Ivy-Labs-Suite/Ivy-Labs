@csrf
<div>
    <x-input-label for="nombre" value="Nombre" />
    <x-text-input id="nombre" name="nombre" type="text" class="mt-1 block w-full" :value="old('nombre', $alojamiento->nombre ?? '')" required autofocus />
    <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="direccion" value="Dirección" />
    <x-text-input id="direccion" name="direccion" type="text" class="mt-1 block w-full" :value="old('direccion', $alojamiento->direccion ?? '')" />
    <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="ciudad" value="Ciudad" />
    <x-text-input id="ciudad" name="ciudad" type="text" class="mt-1 block w-full" :value="old('ciudad', $alojamiento->ciudad ?? '')" required />
    <x-input-error :messages="$errors->get('ciudad')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="url_ical" value="URL del calendario iCal (opcional)" />
    <x-text-input id="url_ical" name="url_ical" type="url" class="mt-1 block w-full" :value="old('url_ical', $alojamiento->url_ical ?? '')" />
    <x-input-error :messages="$errors->get('url_ical')" class="mt-2" />
</div>
<div class="mt-6">
    <x-primary-button>Guardar</x-primary-button>
    <a href="{{ route('alojamientos.index') }}" class="ml-3 text-sm text-gray-600 underline">Cancelar</a>
</div>