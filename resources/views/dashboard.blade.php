<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('cotizaciones.index') }}" class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-200/30 hover:shadow-md transition">
                    <div class="p-6">
                        <div class="text-orange-500 text-2xl mb-2"><i class="fas fa-file-invoice-dollar"></i></div>
                        <div class="text-lg font-bold text-gray-800 dark:text-gray-100">Cotizaciones</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Revisa y gestiona tus cotizaciones.</div>
                    </div>
                </a>
                <a href="{{ route('cotizaciones.create') }}" class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-200/30 hover:shadow-md transition">
                    <div class="p-6">
                        <div class="text-orange-500 text-2xl mb-2"><i class="fas fa-plus-circle"></i></div>
                        <div class="text-lg font-bold text-gray-800 dark:text-gray-100">Nueva cotización</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Crea una cotización para tu vehículo.</div>
                    </div>
                </a>
                <a href="{{ route('historial.index') }}" class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-200/30 hover:shadow-md transition">
                    <div class="p-6">
                        <div class="text-orange-500 text-2xl mb-2"><i class="fas fa-history"></i></div>
                        <div class="text-lg font-bold text-gray-800 dark:text-gray-100">Historial</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Consulta tus cotizaciones realizadas.</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
