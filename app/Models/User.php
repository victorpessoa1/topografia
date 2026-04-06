<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'administrador';

    public const ROLE_GERENTE = 'gerente';

    public const ROLE_USUARIO = 'usuario';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'departamento',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function projectTasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class, 'responsavel_user_id');
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(UserAlert::class);
    }

    public function unreadAlerts(): HasMany
    {
        return $this->alerts()->whereNull('read_at');
    }

    public function isAdministrador(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isGerente(): bool
    {
        return $this->role === self::ROLE_GERENTE;
    }

    public function isUsuario(): bool
    {
        return $this->role === self::ROLE_USUARIO;
    }

    public function podeGerirCadastros(): bool
    {
        return $this->isAdministrador() || $this->isGerente();
    }

    public function podeGerirUsuarios(): bool
    {
        return $this->isAdministrador();
    }

    public function participaProjeto(Project $project): bool
    {
        return $project->tasks()->where('responsavel_user_id', $this->id)->exists();
    }
}
