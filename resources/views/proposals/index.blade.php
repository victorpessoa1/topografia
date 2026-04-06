<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">Propostas</h2>
            <a href="{{ route('proposals.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 text-white text-sm rounded-md hover:bg-emerald-800">Registrar envio</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <div class="bg-white shadow-sm sm:rounded-lg border overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-3 py-2 text-left">Cliente</th>
                            <th class="px-3 py-2 text-left">Nº proposta</th>
                            <th class="px-3 py-2 text-left">Tipo</th>
                            <th class="px-3 py-2 text-left">Envio</th>
                            <th class="px-3 py-2 text-left">Status</th>
                            <th class="px-3 py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($proposals as $p)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2">{{ $p->client->razao_social }}</td>
                                <td class="px-3 py-2">{{ $p->numero_proposta }}</td>
                                <td class="px-3 py-2">{{ $p->tipo_trabalho }}</td>
                                <td class="px-3 py-2">{{ $p->data_envio->format('d/m/Y') }}</td>
                                <td class="px-3 py-2">
                                    @if($p->status==='aguardando')<span class="text-amber-700">Aguardando</span>
                                    @elseif($p->status==='aprovada')<span class="text-emerald-700">Aprovada</span>
                                    @else<span class="text-red-700">Rejeitada</span>@endif
                                </td>
                                <td class="px-3 py-2 text-right"><a href="{{ route('proposals.show', $p) }}" class="text-emerald-700 underline">Ver</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $proposals->links() }}</div>
        </div>
    </div>
</x-app-layout>
