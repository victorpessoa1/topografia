<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-emerald-900">Novo usuário</h2></x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="post" action="{{ route('users.store') }}" class="bg-white shadow-sm sm:rounded-lg border border-gray-100 p-6 space-y-4">
                @csrf
                <div>
                    <x-input-label for="name" value="Nome" />
                    <x-text-input id="name" name="name" class="block mt-1 w-full" :value="old('name')" required />
                </div>
                <div>
                    <x-input-label for="email" value="E-mail" />
                    <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" :value="old('email')" required />
                </div>
                <div>
                    <x-input-label for="password" value="Senha" />
                    <x-text-input id="password" name="password" type="password" class="block mt-1 w-full" required />
                </div>
                <div>
                    <x-input-label for="password_confirmation" value="Confirmar senha" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="block mt-1 w-full" required />
                </div>
                <div>
                    <x-input-label for="role" value="Perfil" />
                    <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="administrador" @selected(old('role')==='administrador')>Administrador</option>
                        <option value="gerente" @selected(old('role')==='gerente')>Gerente</option>
                        <option value="usuario" @selected(old('role','usuario')==='usuario')>Usuário</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="departamento" value="Departamento (relatórios)" />
                    <x-text-input id="departamento" name="departamento" class="block mt-1 w-full" :value="old('departamento')" />
                </div>
                <div class="flex gap-2">
                    <x-primary-button class="!bg-emerald-700 hover:!bg-emerald-800">Salvar</x-primary-button>
                    <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
