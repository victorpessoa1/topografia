<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-emerald-900">Novo projeto</h2></x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="post" action="{{ route('projects.store') }}" class="bg-white border rounded-lg shadow-sm p-6 space-y-4">
                @csrf
                <div>
                    <x-input-label for="client_id" value="Cliente" />
                    <select name="client_id" id="client_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}" @selected(old('client_id')==$c->id)>{{ $c->razao_social }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="titulo" value="Título do projeto" />
                    <x-text-input id="titulo" name="titulo" class="block mt-1 w-full" :value="old('titulo')" required />
                </div>
                <x-primary-button class="!bg-emerald-700 hover:!bg-emerald-800">Criar e definir tarefas</x-primary-button>
                <a href="{{ route('projects.index') }}" class="ms-2 text-sm underline">Voltar</a>
            </form>
        </div>
    </div>
</x-app-layout>
