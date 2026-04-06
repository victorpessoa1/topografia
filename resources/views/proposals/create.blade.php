<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-emerald-900">Registrar proposta</h2></x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="post" action="{{ route('proposals.store') }}" class="bg-white border rounded-lg shadow-sm p-6 space-y-4">
                @csrf
                @include('proposals._form')
                <x-primary-button class="!bg-emerald-700 hover:!bg-emerald-800">Salvar</x-primary-button>
                <a href="{{ route('proposals.index') }}" class="ms-2 text-sm underline">Voltar</a>
            </form>
        </div>
    </div>
</x-app-layout>
