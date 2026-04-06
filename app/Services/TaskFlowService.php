<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\TaskActivityLog;
use App\Models\User;
use App\Models\UserAlert;

class TaskFlowService
{
    public static function log(ProjectTask $task, User $user, string $acao, ?string $detalhe = null): void
    {
        TaskActivityLog::create([
            'project_task_id' => $task->id,
            'user_id' => $user->id,
            'acao' => $acao,
            'detalhe' => $detalhe,
        ]);
    }

    public static function alertUser(int $userId, string $mensagem, ?string $url = null, ?string $titulo = null): void
    {
        UserAlert::create([
            'user_id' => $userId,
            'titulo' => $titulo,
            'mensagem' => $mensagem,
            'url' => $url,
        ]);
    }

    public static function notifyNovaTarefa(ProjectTask $task): void
    {
        $url = route('projects.show', $task->project_id).'#tarefa-'.$task->id;
        self::alertUser(
            $task->responsavel_user_id,
            'Nova tarefa atribuída: «'.$task->titulo.'» no projeto «'.$task->project->titulo.'».',
            $url,
            'Nova tarefa'
        );
    }

    public static function onTarefaConcluida(ProjectTask $task, User $actor): void
    {
        foreach ($task->dependentTasks as $proxima) {
            $url = route('projects.show', $proxima->project_id).'#tarefa-'.$proxima->id;
            self::alertUser(
                $proxima->responsavel_user_id,
                'A tarefa pré-requisito «'.$task->titulo.'» foi concluída. Você pode iniciar «'.$proxima->titulo.'».',
                $url,
                'Pré-requisito concluído'
            );
        }

        self::recalcularProjeto($task->project);
    }

    public static function recalcularProjeto(Project $project): void
    {
        $project->load('tasks');
        $tasks = $project->tasks;

        if ($tasks->isEmpty()) {
            return;
        }

        if ($tasks->every(fn (ProjectTask $t) => $t->status === ProjectTask::STATUS_CONCLUIDA)) {
            $total = $tasks->sum(fn (ProjectTask $t) => $t->duracao_minutos ?? 0);
            $project->update([
                'status' => 'concluido',
                'fluxo_concluido_em' => now(),
                'tempo_total_minutos' => $total,
            ]);
        } elseif ($project->status === 'concluido') {
            $project->update([
                'status' => 'em_andamento',
                'fluxo_concluido_em' => null,
                'tempo_total_minutos' => null,
            ]);
        }
    }
}
