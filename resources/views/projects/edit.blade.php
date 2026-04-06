<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">Editar projeto</h2>
            <a href="{{ route('projects.show', $project) }}" class="text-sm text-emerald-800 underline">Ver resumo</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <x-flash />
            <form method="post" action="{{ route('projects.update', $project) }}" class="bg-white border rounded-lg shadow-sm p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <x-input-label for="client_id" value="Cliente" />
                    <select name="client_id" id="client_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}" @selected(old('client_id', $project->client_id)==$c->id)>{{ $c->razao_social }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="titulo" value="Título" />
                    <x-text-input id="titulo" name="titulo" class="block mt-1 w-full" :value="old('titulo', $project->titulo)" required />
                </div>
                <x-primary-button class="!bg-emerald-700 hover:!bg-emerald-800">Salvar dados do projeto</x-primary-button>
            </form>

            <div class="bg-white border rounded-lg shadow-sm p-6">
                <h3 class="font-medium text-gray-900 mb-4">Adicionar tarefa ao fluxo</h3>
                <form method="post" action="{{ route('projects.tasks.store', $project) }}" class="grid sm:grid-cols-2 gap-4 text-sm">
                    @csrf
                    @include('projects._task_fields', ['outrasTarefas' => $project->tasks, 'task' => null])
                    <div class="sm:col-span-2">
                        <x-primary-button class="!bg-emerald-700 hover:!bg-emerald-800">Incluir tarefa</x-primary-button>
                    </div>
                </form>
            </div>

            <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
                <div class="p-4 border-b font-medium">Tarefas do fluxo (ordem / responsável / dependência)</div>
                <ul class="divide-y text-sm">
                    @forelse($project->tasks as $t)
                        <li class="px-4 py-3 flex flex-wrap justify-between gap-2 items-start">
                            <div>
                                <p class="font-medium">{{ $t->ordem }}. {{ $t->titulo }}</p>
                                <p class="text-gray-600">{{ $t->responsavel->name }}
                                    @if($t->dependsOn) · Depende de: {{ $t->dependsOn->titulo }} @endif
                                    @if($t->tempo_previsto_minutos) · Previsto: {{ $t->tempo_previsto_minutos }} min @endif
                                </p>
                                <p class="text-xs text-gray-500">Status: {{ $t->status }}</p>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('projects.tasks.edit', [$project, $t]) }}" class="text-emerald-700 underline">Editar</a>
                                <form action="{{ route('projects.tasks.destroy', [$project, $t]) }}" method="post" onsubmit="return confirm('Remover tarefa?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 underline">Excluir</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="p-6 text-gray-500">Nenhuma tarefa. Use o formulário acima.</li>
                    @endforelse
                </ul>
            </div>

            @if(auth()->user()->podeGerirCadastros())
                <form action="{{ route('projects.destroy', $project) }}" method="post" onsubmit="return confirm('Excluir projeto inteiro?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 text-sm underline">Excluir projeto</button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
