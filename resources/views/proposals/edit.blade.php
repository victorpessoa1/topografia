<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-emerald-900">Editar proposta</h2></x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="post" action="{{ route('proposals.update', $proposal) }}" class="bg-white border rounded-lg shadow-sm p-6 space-y-4">
                @csrf @method('PUT')
                @include('proposals._form', ['proposal' => $proposal])
                <x-primary-button class="!bg-emerald-700 hover:!bg-emerald-800">Atualizar</x-primary-button>
                <a href="{{ route('proposals.show', $proposal) }}" class="ms-2 text-sm underline">Voltar</a>
            </form>
        </div>
    </div>
</x-app-layout>
