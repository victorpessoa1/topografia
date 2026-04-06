<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:administrador,gerente');
    }

    public function index(): View
    {
        $clients = Client::query()->orderBy('razao_social')->paginate(30);

        return view('clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'razao_social' => ['required', 'string', 'max:255'],
            'cnpj' => ['nullable', 'string', 'max:32'],
            'telefone' => ['nullable', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:255'],
            'endereco' => ['nullable', 'string'],
            'observacoes' => ['nullable', 'string'],
        ]);

        Client::create($data);

        return redirect()->route('clients.index')->with('success', 'Cliente cadastrado.');
    }

    public function show(Client $client): View
    {
        $client->load(['projects' => fn ($q) => $q->orderByDesc('created_at')]);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $data = $request->validate([
            'razao_social' => ['required', 'string', 'max:255'],
            'cnpj' => ['nullable', 'string', 'max:32'],
            'telefone' => ['nullable', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:255'],
            'endereco' => ['nullable', 'string'],
            'observacoes' => ['nullable', 'string'],
        ]);

        $client->update($data);

        return redirect()->route('clients.show', $client)->with('success', 'Cliente atualizado.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Cliente removido.');
    }
}
