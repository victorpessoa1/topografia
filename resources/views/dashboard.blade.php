<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-emerald-900 leading-tight">
            Painel
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-md bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif

            @if($propostasResumo)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white rounded-lg shadow p-4 border border-gray-100">
                        <p class="text-xs uppercase text-gray-500">Enviadas</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $propostasResumo['enviadas'] }}</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4 border border-amber-100">
                        <p class="text-xs uppercase text-amber-800">Aguardando</p>
                        <p class="text-2xl font-semibold text-amber-900">{{ $propostasResumo['aguardando'] }}</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4 border border-emerald-100">
                        <p class="text-xs uppercase text-emerald-800">Aprovadas</p>
                        <p class="text-2xl font-semibold text-emerald-900">{{ $propostasResumo['aprovadas'] }}</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4 border border-red-100">
                        <p class="text-xs uppercase text-red-800">Rejeitadas</p>
                        <p class="text-2xl font-semibold text-red-900">{{ $propostasResumo['rejeitadas'] }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('proposals.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 text-white text-sm font-medium rounded-md hover:bg-emerald-800">Nova proposta</a>
                    <a href="{{ route('reports.propostas') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-sm rounded-md hover:bg-gray-50">Relatório de propostas</a>
                </div>
            @endif

            @if($alertasNaoLidas > 0)
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 flex flex-wrap items-center justify-between gap-2">
                    <span class="text-amber-900 text-sm">Você tem <strong>{{ $alertasNaoLidas }}</strong> alerta(s) não lido(s).</span>
                    <a href="{{ route('alerts.index') }}" class="text-sm font-medium text-amber-900 underline">Ver alertas</a>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-medium text-gray-900">Minhas tarefas em aberto</h3>
                    <p class="text-sm text-gray-500 mt-1">Pendente ou em andamento atribuídas a você.</p>
                </div>
                @if($minhasTarefas->isEmpty())
                    <p class="p-6 text-gray-500 text-sm">Nenhuma tarefa aberta no momento.</p>
                @else
                    <ul class="divide-y divide-gray-100">
                        @foreach($minhasTarefas as $t)
                            <li class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 hover:bg-gray-50/80">
                                <div>
                                    <a href="{{ route('projects.show', $t->project_id) }}#tarefa-{{ $t->id }}" class="font-medium text-emerald-800 hover:underline">{{ $t->titulo }}</a>
                                    <p class="text-sm text-gray-600">{{ $t->project->client->razao_social }} — {{ $t->project->titulo }}</p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($t->status === 'em_andamento') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-700 @endif">
                                    {{ $t->status === 'em_andamento' ? 'Em andamento' : 'Pendente' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
