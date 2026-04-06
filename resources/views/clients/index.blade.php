<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">Clientes</h2>
            <a href="{{ route('clients.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 text-white text-sm font-medium rounded-md hover:bg-emerald-800">Novo cliente</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <p class="text-sm text-gray-600 mb-4">Listagem em ordem alfabética (razão social).</p>
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100 divide-y divide-gray-100">
                @forelse($clients as $c)
                    <a href="{{ route('clients.show', $c) }}" class="block px-4 py-3 hover:bg-emerald-50/50">
                        <span class="font-medium text-emerald-900">{{ $c->razao_social }}</span>
                        @if($c->cnpj)<span class="text-gray-500 text-sm ms-2">{{ $c->cnpj }}</span>@endif
                    </a>
                @empty
                    <p class="p-6 text-gray-500 text-sm">Nenhum cliente cadastrado.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $clients->links() }}</div>
        </div>
    </div>
</x-app-layout>
