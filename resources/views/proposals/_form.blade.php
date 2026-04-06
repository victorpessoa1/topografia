@php $p = $proposal ?? null; @endphp
<div>
    <x-input-label for="client_id" value="Cliente" />
    <select id="client_id" name="client_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        @foreach($clients as $c)
            <option value="{{ $c->id }}" @selected(old('client_id', $p->client_id ?? '') == $c->id)>{{ $c->razao_social }}</option>
        @endforeach
    </select>
</div>
<div>
    <x-input-label for="numero_proposta" value="Número da proposta" />
    <x-text-input id="numero_proposta" name="numero_proposta" class="block mt-1 w-full" :value="old('numero_proposta', $p->numero_proposta ?? '')" required />
</div>
<div>
    <x-input-label for="tipo_trabalho" value="Tipo de trabalho" />
    <x-text-input id="tipo_trabalho" name="tipo_trabalho" class="block mt-1 w-full" :value="old('tipo_trabalho', $p->tipo_trabalho ?? '')" required />
</div>
<div>
    <x-input-label for="data_envio" value="Data de envio" />
    <x-text-input id="data_envio" name="data_envio" type="date" class="block mt-1 w-full" :value="old('data_envio', isset($p) ? $p->data_envio->format('Y-m-d') : now()->format('Y-m-d'))" required />
</div>
<div>
    <x-input-label for="status" value="Status final" />
    <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="aguardando" @selected(old('status', $p->status ?? 'aguardando')==='aguardando')>Aguardando</option>
        <option value="aprovada" @selected(old('status', $p->status ?? '')==='aprovada')>Aprovada</option>
        <option value="rejeitada" @selected(old('status', $p->status ?? '')==='rejeitada')>Rejeitada</option>
    </select>
</div>
