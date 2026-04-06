<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">{{ $client->razao_social }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('clients.edit', $client) }}" class="text-sm text-emerald-800 underline">Editar</a>
                <form action="{{ route('clients.destroy', $client) }}" method="post" onsubmit="return confirm('Excluir cliente?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 underline">Excluir</button>
                </form>
            </div>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <div class="bg-white shadow-sm sm:rounded-lg border p-6 grid sm:grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500">CNPJ</span><p>{{ $client->cnpj ?? '—' }}</p></div>
                <div><span class="text-gray-500">Telefone</span><p>{{ $client->telefone ?? '—' }}</p></div>
                <div><span class="text-gray-500">E-mail</span><p>{{ $client->email ?? '—' }}</p></div>
                <div class="sm:col-span-2"><span class="text-gray-500">Endereço</span><p>{{ $client->endereco ?? '—' }}</p></div>
                @if($client->observacoes)
                    <div class="sm:col-span-2"><span class="text-gray-500">Observações</span><p class="whitespace-pre-line">{{ $client->observacoes }}</p></div>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg border">
                <div class="p-4 border-b"><h3 class="font-medium text-gray-900">Projetos deste cliente</h3></div>
                @if($client->projects->isEmpty())
                    <p class="p-6 text-gray-500 text-sm">Nenhum projeto ainda.</p>
                @else
                    <ul class="divide-y divide-gray-100">
                        @foreach($client->projects as $p)
                            <li class="px-4 py-3 flex justify-between items-center">
                                <a href="{{ route('projects.show', $p) }}" class="text-emerald-800 font-medium hover:underline">{{ $p->titulo }}</a>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100">{{ $p->status }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
