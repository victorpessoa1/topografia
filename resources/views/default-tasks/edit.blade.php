<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-emerald-900">Editar tarefa padrão</h2></x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="post" action="{{ route('default-tasks.update', $defaultTask) }}" class="bg-white border shadow-sm rounded-lg p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <x-input-label for="nome" value="Nome da tarefa" />
                    <x-text-input id="nome" name="nome" class="block mt-1 w-full" :value="old('nome', $defaultTask->nome)" required />
                </div>
                <div>
                    <x-input-label for="departamento" value="Departamento" />
                    <x-text-input id="departamento" name="departamento" class="block mt-1 w-full" :value="old('departamento', $defaultTask->departamento)" />
                </div>
                <x-primary-button class="!bg-emerald-700 hover:!bg-emerald-800">Atualizar</x-primary-button>
                <a href="{{ route('default-tasks.index') }}" class="ms-2 text-sm underline">Voltar</a>
            </form>
        </div>
    </div>
</x-app-layout>
