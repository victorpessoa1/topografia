<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DefaultTaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectTaskController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserAlertController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/alerts', [UserAlertController::class, 'index'])->name('alerts.index');
    Route::post('/alerts/read-all', [UserAlertController::class, 'markAllRead'])->name('alerts.read-all');
    Route::get('/alerts/{userAlert}/open', [UserAlertController::class, 'read'])->name('alerts.open');

    Route::resource('users', UserController::class)->except(['show']);

    Route::resource('clients', ClientController::class);
    Route::resource('default-tasks', DefaultTaskController::class)
        ->parameters(['default-tasks' => 'default_task'])
        ->except(['show']);

    Route::resource('proposals', ProposalController::class);
    Route::post('proposals/{proposal}/criar-projeto', [ProposalController::class, 'criarProjeto'])
        ->name('proposals.criar-projeto');

    Route::resource('projects', ProjectController::class);
    Route::get('projects/{project}/tasks/{projectTask}/edit', [ProjectTaskController::class, 'edit'])->name('projects.tasks.edit');
    Route::post('projects/{project}/tasks', [ProjectTaskController::class, 'store'])->name('projects.tasks.store');
    Route::put('projects/{project}/tasks/{projectTask}', [ProjectTaskController::class, 'update'])->name('projects.tasks.update');
    Route::delete('projects/{project}/tasks/{projectTask}', [ProjectTaskController::class, 'destroy'])->name('projects.tasks.destroy');
    Route::patch('projects/{project}/tasks/{projectTask}/status', [ProjectTaskController::class, 'updateStatus'])
        ->name('projects.tasks.status');

    Route::get('reports/propostas', [ReportController::class, 'propostas'])->name('reports.propostas');
    Route::get('reports/tempos', [ReportController::class, 'tempos'])->name('reports.tempos');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
