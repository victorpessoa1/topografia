<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'client_id',
        'proposal_id',
        'titulo',
        'status',
        'fluxo_concluido_em',
        'tempo_total_minutos',
    ];

    protected $casts = [
        'fluxo_concluido_em' => 'datetime',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class)->orderBy('ordem')->orderBy('id');
    }

    public function tasksEmAndamento(): HasMany
    {
        return $this->tasks()->where('status', 'em_andamento');
    }
}
