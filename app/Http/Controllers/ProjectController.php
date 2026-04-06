<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:administrador,gerente')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Project::query()->with('client')->orderByDesc('created_at');

        if ($user->isUsuario()) {
            $query->whereHas('tasks', fn ($q) => $q->where('responsavel_user_id', $user->id));
        }

        $projects = $query->paginate(20);

        return view('projects.index', compact('projects'));
    }

    public function create(): View
    {
        $clients = Client::orderBy('razao_social')->get();

        return view('projects.create', compact('clients'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'titulo' => ['required', 'string', 'max:255'],
        ]);

        $data['status'] = 'em_andamento';
        $project = Project::create($data);

        return redirect()->route('projects.edit', $project)->with('success', 'Projeto criado.');
    }

    public function show(Request $request, Project $project): View
    {
        $this->authorizeView($request, $project);

        $project->load([
            'client',
            'proposal',
            'tasks.responsavel',
            'tasks.defaultTask',
            'tasks.dependsOn',
            'tasks.activityLogs.user',
        ]);

        return view('projects.show', compact('project'));
    }

    public function edit(Request $request, Project $project): View
    {
        $this->authorizeView($request, $project);

        $clients = Client::orderBy('razao_social')->get();
        $usuarios = \App\Models\User::orderBy('name')->get();
        $tarefasPadrao = \App\Models\DefaultTask::orderBy('nome')->get();
        $project->load(['tasks.responsavel', 'tasks.defaultTask', 'tasks.dependsOn']);

        return view('projects.edit', compact('project', 'clients', 'usuarios', 'tarefasPadrao'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'titulo' => ['required', 'string', 'max:255'],
        ]);

        $project->update($data);

        return redirect()->route('projects.show', $project)->with('success', 'Projeto atualizado.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Projeto removido.');
    }

    private function authorizeView(Request $request, Project $project): void
    {
        $user = $request->user();
        if ($user->podeGerirCadastros()) {
            return;
        }

        if (! $user->participaProjeto($project)) {
            abort(403);
        }
    }
}
