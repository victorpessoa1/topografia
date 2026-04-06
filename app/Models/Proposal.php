<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Proposal extends Model
{
    public const STATUS_AGUARDANDO = 'aguardando';

    public const STATUS_APROVADA = 'aprovada';

    public const STATUS_REJEITADA = 'rejeitada';

    protected $fillable = [
        'client_id',
        'numero_proposta',
        'tipo_trabalho',
        'data_envio',
        'status',
    ];

    protected $casts = [
        'data_envio' => 'date',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): HasOne
    {
        return $this->hasOne(Project::class);
    }
}
