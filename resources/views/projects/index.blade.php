<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">Projetos</h2>
            @if(auth()->user()->podeGerirCadastros())
                <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 text-white text-sm rounded-md hover:bg-emerald-800">Novo projeto</a>
            @endif
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <div class="bg-white border rounded-lg shadow-sm divide-y">
                @forelse($projects as $p)
                    <div class="px-4 py-3 flex flex-wrap justify-between gap-2 items-center">
                        <div>
                            <a href="{{ route('projects.show', $p) }}" class="font-medium text-emerald-900 hover:underline">{{ $p->titulo }}</a>
                            <p class="text-sm text-gray-600">{{ $p->client->razao_social }}</p>
                        </div>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100">{{ $p->status }}</span>
                    </div>
                @empty
                    <p class="p-6 text-gray-500 text-sm">Nenhum projeto encontrado.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $projects->links() }}</div>
        </div>
    </div>
</x-app-layout>
