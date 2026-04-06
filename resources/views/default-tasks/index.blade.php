<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">Tarefas padrão</h2>
            <a href="{{ route('default-tasks.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 text-white text-sm rounded-md hover:bg-emerald-800">Nova tarefa padrão</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <div class="bg-white shadow-sm sm:rounded-lg border divide-y">
                @forelse($defaultTasks as $t)
                    <div class="px-4 py-3 flex justify-between items-center">
                        <div>
                            <p class="font-medium">{{ $t->nome }}</p>
                            <p class="text-xs text-gray-500">{{ $t->departamento ?? '—' }}</p>
                        </div>
                        <div class="space-x-2 text-sm">
                            <a href="{{ route('default-tasks.edit', $t) }}" class="text-emerald-700 underline">Editar</a>
                            <form action="{{ route('default-tasks.destroy', $t) }}" method="post" class="inline" onsubmit="return confirm('Remover?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 underline">Excluir</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="p-6 text-gray-500 text-sm">Nenhuma tarefa padrão.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $defaultTasks->links() }}</div>
        </div>
    </div>
</x-app-layout>
