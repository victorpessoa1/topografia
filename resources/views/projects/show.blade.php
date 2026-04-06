<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">{{ $project->titulo }}</h2>
            <div class="flex flex-wrap gap-3 text-sm">
                @if(auth()->user()->podeGerirCadastros())
                    <a href="{{ route('projects.edit', $project) }}" class="text-emerald-800 underline">Editar fluxo</a>
                @endif
                <a href="{{ route('clients.show', $project->client) }}" class="text-gray-700 underline">{{ $project->client->razao_social }}</a>
            </div>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="grid sm:grid-cols-3 gap-4 text-sm">
                <div class="bg-white border rounded-lg p-4 shadow-sm">
                    <p class="text-gray-500 text-xs uppercase">Status do projeto</p>
                    <p class="text-lg font-semibold">{{ $project->status }}</p>
                </div>
                @if($project->tempo_total_minutos !== null)
                    <div class="bg-white border rounded-lg p-4 shadow-sm sm:col-span-2">
                        <p class="text-gray-500 text-xs uppercase">Tempo total do fluxo (concluído)</p>
                        <p class="text-lg font-semibold">{{ $project->tempo_total_minutos }} minutos</p>
                        @if($project->fluxo_concluido_em)
                            <p class="text-xs text-gray-500 mt-1">Encerrado em {{ $project->fluxo_concluido_em->format('d/m/Y H:i') }}</p>
                        @endif
                    </div>
                @endif
            </div>

            @php $emAndamento = $project->tasks->where('status', 'em_andamento'); @endphp
            <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                <h3 class="font-medium text-amber-900 mb-2">Tarefas em andamento</h3>
                @if($emAndamento->isEmpty())
                    <p class="text-sm text-amber-800">Nenhuma tarefa em andamento neste momento.</p>
                @else
                    <ul class="space-y-1 text-sm text-amber-950">
                        @foreach($emAndamento as $t)
                            <li>• {{ $t->titulo }} — {{ $t->responsavel->name }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
                <div class="p-4 border-b bg-gray-50">
                    <h3 class="font-medium text-gray-900">Fluxo de tarefas</h3>
                    <p class="text-xs text-gray-500 mt-1">Ordem, responsável, dependências, tempos e status.</p>
                </div>
                <ul class="divide-y divide-gray-100">
                    @foreach($project->tasks as $t)
                        <li id="tarefa-{{ $t->id }}" class="p-4 scroll-mt-24">
                            <div class="flex flex-col lg:flex-row lg:justify-between gap-4">
                                <div class="flex-1 space-y-1 text-sm">
                                    <p class="font-medium text-gray-900">{{ $t->ordem }}. {{ $t->titulo }}</p>
                                    <p class="text-gray-600">Responsável: {{ $t->responsavel->name }}</p>
                                    @if($t->dependsOn)
                                        <p class="text-xs text-gray-500">Depende de: {{ $t->dependsOn->titulo }} ({{ $t->dependsOn->status }})</p>
                                    @endif
                                    @if($t->tempo_previsto_minutos)
                                        <p class="text-xs text-gray-500">Tempo previsto: {{ $t->tempo_previsto_minutos }} min</p>
                                    @endif
                                    <p class="text-xs">
                                        <span class="font-medium">Status:</span>
                                        @if($t->status==='pendente') Pendente
                                        @elseif($t->status==='em_andamento') Em andamento
                                        @else Concluída @endif
                                    </p>
                                    @if($t->data_inicio)
                                        <p class="text-xs text-gray-500">Início: {{ $t->data_inicio->format('d/m/Y H:i') }}</p>
                                    @endif
                                    @if($t->data_fim)
                                        <p class="text-xs text-gray-500">Fim: {{ $t->data_fim->format('d/m/Y H:i') }}</p>
                                    @endif
                                    @if($t->duracao_minutos !== null)
                                        <p class="text-xs text-emerald-800 font-medium">Duração: {{ $t->duracao_minutos }} min</p>
                                    @endif
                                </div>
                                @php
                                    $podeAlterarStatus = auth()->user()->podeGerirCadastros() || $t->responsavel_user_id === auth()->id();
                                @endphp
                                @if($podeAlterarStatus)
                                    <form method="post" action="{{ route('projects.tasks.status', [$project, $t]) }}" class="flex flex-wrap items-end gap-2">
                                        @csrf @method('PATCH')
                                        <div>
                                            <label class="text-xs text-gray-500 block mb-1">Alterar status</label>
                                            <select name="status" class="border-gray-300 rounded-md shadow-sm text-sm">
                                                <option value="pendente" @selected($t->status==='pendente')>Pendente</option>
                                                <option value="em_andamento" @selected($t->status==='em_andamento')>Em andamento</option>
                                                <option value="concluida" @selected($t->status==='concluida')>Concluída</option>
                                            </select>
                                        </div>
                                        <x-primary-button class="!bg-emerald-700 hover:!bg-emerald-800 !py-2">Aplicar</x-primary-button>
                                    </form>
                                @endif
                            </div>
                            @if($t->activityLogs->isNotEmpty())
                                <details class="mt-3 text-xs text-gray-600">
                                    <summary class="cursor-pointer text-emerald-800">Histórico de ações</summary>
                                    <ul class="mt-2 space-y-1 pl-4 border-l-2 border-emerald-100">
                                        @foreach($t->activityLogs as $log)
                                            <li>{{ $log->created_at->format('d/m/Y H:i') }} — {{ $log->user->name }}: {{ $log->acao }} @if($log->detalhe) ({{ $log->detalhe }}) @endif</li>
                                        @endforeach
                                    </ul>
                                </details>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
