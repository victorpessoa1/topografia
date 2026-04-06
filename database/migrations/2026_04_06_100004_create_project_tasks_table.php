<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('default_task_id')->nullable()->constrained('default_tasks')->nullOnDelete();
            $table->string('titulo');
            $table->foreignId('responsavel_user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('ordem')->default(0);
            $table->unsignedInteger('tempo_previsto_minutos')->nullable();
            $table->unsignedBigInteger('depends_on_task_id')->nullable();
            $table->string('status', 32)->default('pendente');
            $table->timestamp('data_inicio')->nullable();
            $table->timestamp('data_fim')->nullable();
            $table->timestamps();
        });

        Schema::table('project_tasks', function (Blueprint $table) {
            $table->foreign('depends_on_task_id')
                ->references('id')
                ->on('project_tasks')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_tasks');
    }
};
