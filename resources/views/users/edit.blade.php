<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-emerald-900">Editar usuário</h2></x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="post" action="{{ route('users.update', $user) }}" class="bg-white shadow-sm sm:rounded-lg border border-gray-100 p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <x-input-label for="name" value="Nome" />
                    <x-text-input id="name" name="name" class="block mt-1 w-full" :value="old('name', $user->name)" required />
                </div>
                <div>
                    <x-input-label for="email" value="E-mail" />
                    <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" :value="old('email', $user->email)" required />
                </div>
                <div>
                    <x-input-label for="password" value="Nova senha (opcional)" />
                    <x-text-input id="password" name="password" type="password" class="block mt-1 w-full" />
                </div>
                <div>
                    <x-input-label for="password_confirmation" value="Confirmar nova senha" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="block mt-1 w-full" />
                </div>
                <div>
                    <x-input-label for="role" value="Perfil" />
                    <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value="administrador" @selected(old('role', $user->role)==='administrador')>Administrador</option>
                        <option value="gerente" @selected(old('role', $user->role)==='gerente')>Gerente</option>
                        <option value="usuario" @selected(old('role', $user->role)==='usuario')>Usuário</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="departamento" value="Departamento" />
                    <x-text-input id="departamento" name="departamento" class="block mt-1 w-full" :value="old('departamento', $user->departamento)" />
                </div>
                <div class="flex gap-2">
                    <x-primary-button class="!bg-emerald-700 hover:!bg-emerald-800">Atualizar</x-primary-button>
                    <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm">Voltar</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
