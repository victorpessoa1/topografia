<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Proposal;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProposalController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:administrador,gerente');
    }

    public function index(): View
    {
        $proposals = Proposal::query()->with('client')->orderByDesc('data_envio')->paginate(25);

        return view('proposals.index', compact('proposals'));
    }

    public function create(): View
    {
        $clients = Client::orderBy('razao_social')->get();

        return view('proposals.create', compact('clients'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Proposal::create($data);

        return redirect()->route('proposals.index')->with('success', 'Proposta registrada.');
    }

    public function show(Proposal $proposal): View
    {
        $proposal->load(['client', 'project']);

        return view('proposals.show', compact('proposal'));
    }

    public function edit(Proposal $proposal): View
    {
        $clients = Client::orderBy('razao_social')->get();

        return view('proposals.edit', compact('proposal', 'clients'));
    }

    public function update(Request $request, Proposal $proposal): RedirectResponse
    {
        $data = $this->validated($request);
        $proposal->update($data);

        return redirect()->route('proposals.show', $proposal)->with('success', 'Proposta atualizada.');
    }

    public function destroy(Proposal $proposal): RedirectResponse
    {
        $proposal->delete();

        return redirect()->route('proposals.index')->with('success', 'Proposta removida.');
    }

    public function criarProjeto(Proposal $proposal): RedirectResponse
    {
        if ($proposal->status !== Proposal::STATUS_APROVADA) {
            return back()->withErrors(['projeto' => 'Somente propostas aprovadas geram projeto.']);
        }

        if ($proposal->project) {
            return redirect()->route('projects.show', $proposal->project)->with('success', 'Projeto já existente.');
        }

        $project = Project::create([
            'client_id' => $proposal->client_id,
            'proposal_id' => $proposal->id,
            'titulo' => 'Projeto — '.$proposal->numero_proposta.' — '.$proposal->client->razao_social,
            'status' => 'em_andamento',
        ]);

        return redirect()->route('projects.edit', $project)->with('success', 'Projeto criado. Defina o fluxo de tarefas.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'numero_proposta' => ['required', 'string', 'max:255'],
            'tipo_trabalho' => ['required', 'string', 'max:255'],
            'data_envio' => ['required', 'date'],
            'status' => ['required', Rule::in([
                Proposal::STATUS_AGUARDANDO,
                Proposal::STATUS_APROVADA,
                Proposal::STATUS_REJEITADA,
            ])],
        ]);
    }
}
