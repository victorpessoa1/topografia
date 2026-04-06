<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectTask;
use App\Services\TaskFlowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProjectTaskController extends Controller
{
    public function edit(Request $request, Project $project, ProjectTask $projectTask): View
    {
        $this->authorizeGerente($request);

        if ($projectTask->project_id !== $project->id) {
            abort(404);
        }

        $usuarios = \App\Models\User::orderBy('name')->get();
        $tarefasPadrao = \App\Models\DefaultTask::orderBy('nome')->get();
        $outrasTarefas = $project->tasks()->where('id', '!=', $projectTask->id)->orderBy('ordem')->get();

        return view('projects.tasks.edit', compact('project', 'projectTask', 'usuarios', 'tarefasPadrao', 'outrasTarefas'));
    }

    public function store(Request $request, Project $project)
    {
        $this->authorizeGerente($request);

        $data = $this->validateTask($request, $project);

        $task = $project->tasks()->create($data);
        TaskFlowService::log($task, $request->user(), 'criada', 'Tarefa incluída no fluxo.');
        TaskFlowService::notifyNovaTarefa($task->load('project'));

        return redirect()->route('projects.edit', $project)->with('success', 'Tarefa adicionada ao fluxo.');
    }

    public function update(Request $request, Project $project, ProjectTask $projectTask)
    {
        $this->authorizeGerente($request);

        if ($projectTask->project_id !== $project->id) {
            abort(404);
        }

        $data = $this->validateTask($request, $project, $projectTask->id);

        $projectTask->update($data);
        TaskFlowService::log($projectTask, $request->user(), 'atualizada', 'Dados da tarefa alterados.');

        if ($projectTask->wasChanged('responsavel_user_id')) {
            TaskFlowService::notifyNovaTarefa($projectTask->load('project'));
        }

        TaskFlowService::recalcularProjeto($project->fresh());

        return redirect()->route('projects.edit', $project)->with('success', 'Tarefa atualizada.');
    }

    public function destroy(Request $request, Project $project, ProjectTask $projectTask): RedirectResponse
    {
        $this->authorizeGerente($request);

        if ($projectTask->project_id !== $project->id) {
            abort(404);
        }

        if ($project->tasks()->where('depends_on_task_id', $projectTask->id)->exists()) {
            return back()->withErrors(['tarefa' => 'Remova primeiro as dependências que apontam para esta tarefa.']);
        }

        $projectTask->delete();
        TaskFlowService::recalcularProjeto($project->fresh());

        return redirect()->route('projects.edit', $project)->with('success', 'Tarefa removida.');
    }

    public function updateStatus(Request $request, Project $project, ProjectTask $projectTask): RedirectResponse
    {
        if ($projectTask->project_id !== $project->id) {
            abort(404);
        }

        $user = $request->user();
        if (! $user->podeGerirCadastros() && $projectTask->responsavel_user_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'status' => ['required', 'in:pendente,em_andamento,concluida'],
        ]);

        $novo = $request->input('status');
        $anterior = $projectTask->status;

        if ($novo === ProjectTask::STATUS_EM_ANDAMENTO) {
            if ($projectTask->depends_on_task_id) {
                $dep = ProjectTask::find($projectTask->depends_on_task_id);
                if ($dep && $dep->status !== ProjectTask::STATUS_CONCLUIDA) {
                    throw ValidationException::withMessages([
                        'status' => 'Conclua primeiro a tarefa pré-requisito: «'.$dep->titulo.'».',
                    ]);
                }
            }
        }

        $updates = ['status' => $novo];

        if ($novo === ProjectTask::STATUS_EM_ANDAMENTO && $anterior !== ProjectTask::STATUS_EM_ANDAMENTO) {
            $updates['data_inicio'] = $projectTask->data_inicio ?? now();
            $updates['data_fim'] = null;
        }

        if ($novo === ProjectTask::STATUS_CONCLUIDA) {
            $updates['data_fim'] = now();
            if (! $projectTask->data_inicio) {
                $updates['data_inicio'] = now();
            }
        }

        if ($novo === ProjectTask::STATUS_PENDENTE) {
            $updates['data_inicio'] = null;
            $updates['data_fim'] = null;
        }

        $projectTask->update($updates);

        if ($novo === ProjectTask::STATUS_EM_ANDAMENTO && $anterior !== ProjectTask::STATUS_EM_ANDAMENTO) {
            TaskFlowService::log($projectTask, $user, 'iniciada', 'Execução iniciada.');
        }

        if ($novo === ProjectTask::STATUS_CONCLUIDA && $anterior !== ProjectTask::STATUS_CONCLUIDA) {
            TaskFlowService::log($projectTask, $user, 'concluída', 'Tarefa finalizada.');
            TaskFlowService::onTarefaConcluida($projectTask->fresh(['dependentTasks', 'project']), $user);
        } else {
            TaskFlowService::recalcularProjeto($project->fresh());
        }

        return redirect()->route('projects.show', $project)->with('success', 'Status da tarefa atualizado.');
    }

    private function authorizeGerente(Request $request): void
    {
        if (! $request->user()->podeGerirCadastros()) {
            abort(403);
        }
    }

    private function validateTask(Request $request, Project $project, ?int $ignoreId = null): array
    {
        $request->merge([
            'default_task_id' => $request->input('default_task_id') ?: null,
            'depends_on_task_id' => $request->input('depends_on_task_id') ?: null,
        ]);

        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'default_task_id' => ['nullable', 'exists:default_tasks,id'],
            'responsavel_user_id' => ['required', 'exists:users,id'],
            'ordem' => ['nullable', 'integer', 'min:0'],
            'tempo_previsto_minutos' => ['nullable', 'integer', 'min:0'],
            'depends_on_task_id' => [
                'nullable',
                'exists:project_tasks,id',
                function ($attribute, $value, $fail) use ($project, $ignoreId) {
                    if (! $value) {
                        return;
                    }
                    $t = ProjectTask::find($value);
                    if (! $t || $t->project_id !== $project->id) {
                        $fail('A dependência deve ser outra tarefa deste projeto.');
                    }
                    if ($ignoreId && (int) $value === (int) $ignoreId) {
                        $fail('Uma tarefa não pode depender de si mesma.');
                    }
                },
            ],
        ]);

        $data['ordem'] = (int) ($data['ordem'] ?? 0);

        return $data;
    }
}
