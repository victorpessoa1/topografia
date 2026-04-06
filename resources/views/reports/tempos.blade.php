<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">Relatório — Tempos</h2>
            <a href="{{ route('reports.propostas') }}" class="text-sm text-emerald-800 underline">Propostas</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <p class="text-sm text-gray-600">Somente tarefas concluídas com início e fim registrados.</p>

            <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
                <div class="p-4 border-b font-medium">Por departamento</div>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Departamento</th><th class="px-4 py-2 text-right">Minutos</th></tr></thead>
                    <tbody class="divide-y">
                        @forelse($porDepartamento as $row)
                            <tr><td class="px-4 py-2">{{ $row->departamento }}</td><td class="px-4 py-2 text-right">{{ number_format($row->total_minutos, 0, ',', '.') }}</td></tr>
                        @empty
                            <tr><td colspan="2" class="px-4 py-4 text-gray-500">Sem dados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
                <div class="p-4 border-b font-medium">Por funcionário</div>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Nome</th><th class="px-4 py-2 text-left">Departamento</th><th class="px-4 py-2 text-right">Minutos</th></tr></thead>
                    <tbody class="divide-y">
                        @forelse($porFuncionario as $row)
                            <tr>
                                <td class="px-4 py-2">{{ $row->responsavel->name ?? '—' }}</td>
                                <td class="px-4 py-2">{{ $row->responsavel->departamento ?? '—' }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($row->total_minutos, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-4 text-gray-500">Sem dados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
                <div class="p-4 border-b font-medium">Por tipo de tarefa</div>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Tipo</th><th class="px-4 py-2 text-right">Minutos</th></tr></thead>
                    <tbody class="divide-y">
                        @forelse($porTipo as $row)
                            <tr><td class="px-4 py-2">{{ $row->tipo }}</td><td class="px-4 py-2 text-right">{{ number_format($row->total_minutos, 0, ',', '.') }}</td></tr>
                        @empty
                            <tr><td colspan="2" class="px-4 py-4 text-gray-500">Sem dados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
