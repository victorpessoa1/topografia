<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">Proposta {{ $proposal->numero_proposta }}</h2>
            <div class="flex gap-3 text-sm">
                <a href="{{ route('proposals.edit', $proposal) }}" class="text-emerald-800 underline">Editar</a>
                <form action="{{ route('proposals.destroy', $proposal) }}" method="post" onsubmit="return confirm('Excluir proposta?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 underline">Excluir</button>
                </form>
            </div>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <div class="bg-white border rounded-lg shadow-sm p-6 space-y-2 text-sm">
                <p><span class="text-gray-500">Cliente:</span> <a href="{{ route('clients.show', $proposal->client) }}" class="text-emerald-800 font-medium hover:underline">{{ $proposal->client->razao_social }}</a></p>
                <p><span class="text-gray-500">Tipo de trabalho:</span> {{ $proposal->tipo_trabalho }}</p>
                <p><span class="text-gray-500">Data envio:</span> {{ $proposal->data_envio->format('d/m/Y') }}</p>
                <p><span class="text-gray-500">Status:</span>
                    @if($proposal->status==='aguardando') Aguardando
                    @elseif($proposal->status==='aprovada') Aprovada
                    @else Rejeitada @endif
                </p>
            </div>

            @if($proposal->status === \App\Models\Proposal::STATUS_APROVADA)
                <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-4 flex flex-wrap items-center gap-3">
                    @if($proposal->project)
                        <a href="{{ route('projects.show', $proposal->project) }}" class="inline-flex px-4 py-2 bg-emerald-700 text-white text-sm rounded-md hover:bg-emerald-800">Abrir projeto</a>
                    @else
                        <form action="{{ route('proposals.criar-projeto', $proposal) }}" method="post">
                            @csrf
                            <button type="submit" class="inline-flex px-4 py-2 bg-emerald-700 text-white text-sm rounded-md hover:bg-emerald-800">Criar projeto a partir desta proposta</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
