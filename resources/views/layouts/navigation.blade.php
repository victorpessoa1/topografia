@php
    $u = auth()->user();
    $naoLidas = $u ? $u->unreadAlerts()->count() : 0;
@endphp
<nav x-data="{ open: false }" class="bg-white border-b border-emerald-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <span class="text-lg font-semibold text-emerald-800 tracking-tight">DGP Topografia</span>
                    </a>
                </div>

                <div class="hidden space-x-1 sm:-my-px sm:ms-8 sm:flex sm:items-center flex-wrap">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Painel
                    </x-nav-link>

                    @if($u?->podeGerirUsuarios())
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                            Usuários
                        </x-nav-link>
                    @endif

                    @if($u?->podeGerirCadastros())
                        <x-nav-link :href="route('clients.index')" :active="request()->routeIs('clients.*')">
                            Clientes
                        </x-nav-link>
                        <x-nav-link :href="route('default-tasks.index')" :active="request()->routeIs('default-tasks.*')">
                            Tarefas padrão
                        </x-nav-link>
                        <x-nav-link :href="route('proposals.index')" :active="request()->routeIs('proposals.*')">
                            Propostas
                        </x-nav-link>
                    @endif

                    <x-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')">
                        Projetos
                    </x-nav-link>

                    @if($u?->podeGerirCadastros())
                        <x-nav-link :href="route('reports.propostas')" :active="request()->routeIs('reports.*')">
                            Relatórios
                        </x-nav-link>
                    @endif

                    <x-nav-link :href="route('alerts.index')" :active="request()->routeIs('alerts.*')">
                        Alertas
                        @if($naoLidas > 0)
                            <span class="ms-1 inline-flex items-center justify-center px-2 py-0.5 text-xs font-medium rounded-full bg-amber-100 text-amber-900">{{ $naoLidas }}</span>
                        @endif
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <span class="text-xs text-gray-500 me-4 hidden lg:inline">{{ $u->departamento ?? '—' }} · {{ ucfirst($u->role) }}</span>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-600 bg-white hover:text-emerald-800 focus:outline-none transition">
                            <div>{{ $u->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Perfil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Sair
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-emerald-50">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-emerald-50">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="route('dashboard')">Painel</x-responsive-nav-link>
            @if($u?->podeGerirUsuarios())
                <x-responsive-nav-link :href="route('users.index')">Usuários</x-responsive-nav-link>
            @endif
            @if($u?->podeGerirCadastros())
                <x-responsive-nav-link :href="route('clients.index')">Clientes</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('default-tasks.index')">Tarefas padrão</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('proposals.index')">Propostas</x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('projects.index')">Projetos</x-responsive-nav-link>
            @if($u?->podeGerirCadastros())
                <x-responsive-nav-link :href="route('reports.propostas')">Relatórios</x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('alerts.index')">Alertas @if($naoLidas)({{ $naoLidas }})@endif</x-responsive-nav-link>
        </div>
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-gray-800">{{ $u->name }}</div>
                <div class="text-sm text-gray-500">{{ $u->email }}</div>
            </div>
            <div class="mt-3 space-y-1 px-2">
                <x-responsive-nav-link :href="route('profile.edit')">Perfil</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Sair</x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
