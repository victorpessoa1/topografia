@php
    $task = $task ?? null;
    $oldPrefix = $task ? null : null;
@endphp
<div class="sm:col-span-2">
    <x-input-label for="titulo" value="Título da tarefa" />
    <x-text-input id="titulo" name="titulo" class="block mt-1 w-full" :value="old('titulo', $task->titulo ?? '')" required />
    <p class="text-xs text-gray-500 mt-1">Pode preencher manualmente ou alinhar a uma tarefa padrão abaixo.</p>
</div>
<div>
    <x-input-label for="default_task_id" value="Tarefa padrão (opcional)" />
    <select name="default_task_id" id="default_task_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="">— Nenhuma —</option>
        @foreach($tarefasPadrao as $dt)
            <option value="{{ $dt->id }}" @selected(old('default_task_id', $task->default_task_id ?? '') == $dt->id)>{{ $dt->nome }}</option>
        @endforeach
    </select>
</div>
<div>
    <x-input-label for="responsavel_user_id" value="Responsável" />
    <select name="responsavel_user_id" id="responsavel_user_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        @foreach($usuarios as $u)
            <option value="{{ $u->id }}" @selected(old('responsavel_user_id', $task->responsavel_user_id ?? '') == $u->id)>{{ $u->name }}</option>
        @endforeach
    </select>
</div>
<div>
    <x-input-label for="ordem" value="Ordem no fluxo" />
    <x-text-input id="ordem" name="ordem" type="number" min="0" class="block mt-1 w-full" :value="old('ordem', $task->ordem ?? 0)" />
</div>
<div>
    <x-input-label for="tempo_previsto_minutos" value="Tempo previsto (minutos)" />
    <x-text-input id="tempo_previsto_minutos" name="tempo_previsto_minutos" type="number" min="0" class="block mt-1 w-full" :value="old('tempo_previsto_minutos', $task->tempo_previsto_minutos ?? '')" />
</div>
<div class="sm:col-span-2">
    <x-input-label for="depends_on_task_id" value="Depende da conclusão de (opcional)" />
    <select name="depends_on_task_id" id="depends_on_task_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="">— Independente —</option>
        @foreach($outrasTarefas as $ot)
            @if(!$task || $ot->id !== $task->id)
                <option value="{{ $ot->id }}" @selected(old('depends_on_task_id', $task->depends_on_task_id ?? '') == $ot->id)>{{ $ot->titulo }}</option>
            @endif
        @endforeach
    </select>
</div>
