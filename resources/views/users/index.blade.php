<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">Usuários</h2>
            <a href="{{ route('users.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-700 text-white text-sm font-medium rounded-md hover:bg-emerald-800">Novo usuário</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-600">Nome</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600">E-mail</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600">Perfil</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600">Departamento</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50/80">
                                <td class="px-4 py-3">{{ $user->name }}</td>
                                <td class="px-4 py-3">{{ $user->email }}</td>
                                <td class="px-4 py-3">{{ $user->role }}</td>
                                <td class="px-4 py-3">{{ $user->departamento ?? '—' }}</td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <a href="{{ route('users.edit', $user) }}" class="text-emerald-700 hover:underline">Editar</a>
                                    <form action="{{ route('users.destroy', $user) }}" method="post" class="inline" onsubmit="return confirm('Remover este usuário?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="px-4 py-3">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
