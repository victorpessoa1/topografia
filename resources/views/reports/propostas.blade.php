<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">Relatório — Propostas</h2>
            <a href="{{ route('reports.tempos') }}" class="text-sm text-emerald-800 underline">Tempos de execução</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white border rounded-lg p-4 shadow-sm">
                    <p class="text-xs text-gray-500 uppercase">Enviadas</p>
                    <p class="text-2xl font-bold">{{ $totais['enviadas'] }}</p>
                </div>
                <div class="bg-white border rounded-lg p-4 shadow-sm border-amber-100">
                    <p class="text-xs text-amber-800 uppercase">Aguardando</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $totais['aguardando'] }}</p>
                </div>
                <div class="bg-white border rounded-lg p-4 shadow-sm border-emerald-100">
                    <p class="text-xs text-emerald-800 uppercase">Aprovadas</p>
                    <p class="text-2xl font-bold text-emerald-900">{{ $totais['aprovadas'] }}</p>
                </div>
                <div class="bg-white border rounded-lg p-4 shadow-sm border-red-100">
                    <p class="text-xs text-red-800 uppercase">Rejeitadas</p>
                    <p class="text-2xl font-bold text-red-900">{{ $totais['rejeitadas'] }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
