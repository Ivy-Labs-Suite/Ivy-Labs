<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bienvenido a tu Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900">
    
    <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-100">
        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <div>
            <h3 class="text-lg font-bold text-gray-900">
                {{ __("¡Estás dentro!") }}
            </h3>
            <p class="text-sm text-gray-600">
                {{ __("Bienvenido a tu panel de gestión. ¿Qué te gustaría hacer hoy?") }}
            </p>
        </div>
    </div>

   
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        
        <a href="{{ route('alojamientos.index') }}" class="group block p-6 bg-slate-50 hover:bg-indigo-50/50 border border-gray-200 hover:border-indigo-300 rounded-xl transition-all duration-200">
            <div class="flex items-center justify-between mb-3">
                <div class="p-2.5 bg-white rounded-lg shadow-sm text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                </div>
                <span class="text-sm font-medium text-indigo-600 group-hover:translate-x-1 transition-transform">
                    {{ __("Ir a Alojamientos") }} &rarr;
                </span>
            </div>
            <h4 class="text-base font-semibold text-gray-900 mb-1">
                {{ __("Gestionar Alojamientos") }}
            </h4>
            <p class="text-sm text-gray-600 leading-relaxed">
                {{ __("Pulsa en Alojamientos para gestionar tus propiedades, tarifas y disponibilidad.") }}
            </p>
        </a>

       
        <a href="{{ route('reservas.index') }}" class="group block p-6 bg-slate-50 hover:bg-amber-50/50 border border-gray-200 hover:border-amber-300 rounded-xl transition-all duration-200">
            <div class="flex items-center justify-between mb-3">
                <div class="p-2.5 bg-white rounded-lg shadow-sm text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="text-sm font-medium text-amber-600 group-hover:translate-x-1 transition-transform">
                    {{ __("Ver Reservas") }} &rarr;
                </span>
            </div>
            <h4 class="text-base font-semibold text-gray-900 mb-1">
                {{ __("Control de Reservas") }}
            </h4>
            <p class="text-sm text-gray-600 leading-relaxed">
                {{ __("Desde reservas podrás ver de forma centralizada tus reservas pendientes y confirmadas.") }}
            </p>
        </a>

    </div>
</div>
            </div>
        </div>
    </div>
</x-app-layout>
