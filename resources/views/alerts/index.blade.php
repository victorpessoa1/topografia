<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-semibold text-xl text-emerald-900">Alertas</h2>
            @if(auth()->user()->unreadAlerts()->exists())
                <form method="post" action="{{ route('alerts.read-all') }}">
                    @csrf
                    <button type="submit" class="text-sm text-emerald-800 underline">Marcar todos como lidos</button>
                </form>
            @endif
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <div class="bg-white border rounded-lg shadow-sm divide-y">
                @forelse($alerts as $a)
                    <div class="p-4 flex flex-col gap-1 {{ $a->read_at ? 'opacity-70' : 'bg-amber-50/40' }}">
                        <div class="flex justify-between gap-2">
                            <p class="font-medium text-sm">{{ $a->titulo ?? 'Alerta' }}</p>
                            <span class="text-xs text-gray-500">{{ $a->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <p class="text-sm text-gray-700">{{ $a->mensagem }}</p>
                        <div class="flex gap-3 mt-1">
                            <a href="{{ route('alerts.open', $a) }}" class="text-sm text-emerald-800 underline">Abrir</a>
                        </div>
                    </div>
                @empty
                    <p class="p-6 text-gray-500 text-sm">Nenhum alerta.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $alerts->links() }}</div>
        </div>
    </div>
</x-app-layout>
