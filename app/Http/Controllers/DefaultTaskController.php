<?php

namespace App\Http\Controllers;

use App\Models\DefaultTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DefaultTaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:administrador,gerente');
    }

    public function index(): View
    {
        $defaultTasks = DefaultTask::query()->orderBy('nome')->paginate(30);

        return view('default-tasks.index', compact('defaultTasks'));
    }

    public function create(): View
    {
        return view('default-tasks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'departamento' => ['nullable', 'string', 'max:255'],
        ]);

        DefaultTask::create($data);

        return redirect()->route('default-tasks.index')->with('success', 'Tarefa padrão criada.');
    }

    public function edit(DefaultTask $default_task): View
    {
        return view('default-tasks.edit', ['defaultTask' => $default_task]);
    }

    public function update(Request $request, DefaultTask $default_task): RedirectResponse
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'departamento' => ['nullable', 'string', 'max:255'],
        ]);

        $default_task->update($data);

        return redirect()->route('default-tasks.index')->with('success', 'Tarefa padrão atualizada.');
    }

    public function destroy(DefaultTask $default_task): RedirectResponse
    {
        $default_task->delete();

        return redirect()->route('default-tasks.index')->with('success', 'Tarefa padrão removida.');
    }
}
