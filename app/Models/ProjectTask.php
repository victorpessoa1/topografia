<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectTask extends Model
{
    public const STATUS_PENDENTE = 'pendente';

    public const STATUS_EM_ANDAMENTO = 'em_andamento';

    public const STATUS_CONCLUIDA = 'concluida';

    protected $fillable = [
        'project_id',
        'default_task_id',
        'titulo',
        'responsavel_user_id',
        'ordem',
        'tempo_previsto_minutos',
        'depends_on_task_id',
        'status',
        'data_inicio',
        'data_fim',
    ];

    protected $casts = [
        'data_inicio' => 'datetime',
        'data_fim' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function defaultTask(): BelongsTo
    {
        return $this->belongsTo(DefaultTask::class);
    }

    public function responsavel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsavel_user_id');
    }

    public function dependsOn(): BelongsTo
    {
        return $this->belongsTo(ProjectTask::class, 'depends_on_task_id');
    }

    public function dependentTasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class, 'depends_on_task_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(TaskActivityLog::class)->orderByDesc('created_at');
    }

    public function getDuracaoMinutosAttribute(): ?int
    {
        if (! $this->data_inicio || ! $this->data_fim) {
            return null;
        }

        return (int) $this->data_inicio->diffInMinutes($this->data_fim);
    }

    public function tipoRelatorio(): string
    {
        return $this->defaultTask?->nome ?? $this->titulo;
    }
}
