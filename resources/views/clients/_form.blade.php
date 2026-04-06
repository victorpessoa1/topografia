@php $c = $client ?? null; @endphp
<div>
    <x-input-label for="razao_social" value="Razão social" />
    <x-text-input id="razao_social" name="razao_social" class="block mt-1 w-full" :value="old('razao_social', $c->razao_social ?? '')" required />
</div>
<div>
    <x-input-label for="cnpj" value="CNPJ" />
    <x-text-input id="cnpj" name="cnpj" class="block mt-1 w-full" :value="old('cnpj', $c->cnpj ?? '')" />
</div>
<div>
    <x-input-label for="telefone" value="Telefone" />
    <x-text-input id="telefone" name="telefone" class="block mt-1 w-full" :value="old('telefone', $c->telefone ?? '')" />
</div>
<div>
    <x-input-label for="email" value="E-mail" />
    <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" :value="old('email', $c->email ?? '')" />
</div>
<div>
    <x-input-label for="endereco" value="Endereço" />
    <textarea id="endereco" name="endereco" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('endereco', $c->endereco ?? '') }}</textarea>
</div>
<div>
    <x-input-label for="observacoes" value="Observações" />
    <textarea id="observacoes" name="observacoes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('observacoes', $c->observacoes ?? '') }}</textarea>
</div>
