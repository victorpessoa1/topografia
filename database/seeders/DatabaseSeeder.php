<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\DefaultTask;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->create([
            'name' => 'Administrador',
            'email' => 'admin@dgntopografia.com.br',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'departamento' => 'Gestão',
        ]);

        User::query()->create([
            'name' => 'Mariana Gerente',
            'email' => 'gerente@dgntopografia.com.br',
            'password' => 'password',
            'role' => User::ROLE_GERENTE,
            'departamento' => 'Projetos',
        ]);

        User::query()->create([
            'name' => 'Técnico Silva',
            'email' => 'usuario@dgntopografia.com.br',
            'password' => 'password',
            'role' => User::ROLE_USUARIO,
            'departamento' => 'Campo',
        ]);

        DefaultTask::create(['nome' => 'Levantamento topográfico', 'departamento' => 'Campo']);
        DefaultTask::create(['nome' => 'Processamento de dados', 'departamento' => 'Escritório']);
        DefaultTask::create(['nome' => 'Elaboração de planta', 'departamento' => 'CAD']);

        Client::create([
            'razao_social' => 'Cliente Exemplo Ltda',
            'cnpj' => '12.345.678/0001-90',
            'telefone' => '(11) 4000-0000',
            'email' => 'contato@cliente.com',
            'endereco' => 'São Paulo, SP',
        ]);
    }
}
