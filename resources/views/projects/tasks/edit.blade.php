<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-emerald-900">Editar tarefa</h2></x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <p class="text-sm text-gray-600 mb-4">Projeto: <a href="{{ route('projects.edit', $project) }}" class="text-emerald-800 underline">{{ $project->titulo }}</a></p>
            <form method="post" action="{{ route('projects.tasks.update', [$project, $projectTask]) }}" class="bg-white border rounded-lg shadow-sm p-6 grid sm:grid-cols-2 gap-4">
                @csrf @method('PUT')
                @include('projects._task_fields', [
                    'task' => $projectTask,
                    'tarefasPadrao' => $tarefasPadrao,
                    'usuarios' => $usuarios,
                    'outrasTarefas' => $outrasTarefas,
                ])
                <div class="sm:col-span-2 flex gap-2">
                    <x-primary-button class="!bg-emerald-700 hover:!bg-emerald-800">Salvar</x-primary-button>
                    <a href="{{ route('projects.edit', $project) }}" class="inline-flex items-center px-4 py-2 border rounded-md text-sm">Voltar</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
