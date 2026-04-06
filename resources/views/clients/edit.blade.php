<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-emerald-900">Editar cliente</h2></x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="post" action="{{ route('clients.update', $client) }}" class="bg-white shadow-sm sm:rounded-lg border p-6 space-y-4">
                @csrf @method('PUT')
                @include('clients._form', ['client' => $client])
                <div class="flex gap-2 pt-2">
                    <x-primary-button class="!bg-emerald-700 hover:!bg-emerald-800">Atualizar</x-primary-button>
                    <a href="{{ route('clients.show', $client) }}" class="inline-flex items-center px-4 py-2 border rounded-md text-sm">Voltar</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
