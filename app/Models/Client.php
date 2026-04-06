<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'razao_social',
        'cnpj',
        'telefone',
        'email',
        'endereco',
        'observacoes',
    ];

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
