<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use App\Models\ProjectTask;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $propostasResumo = null;
        if ($user->podeGerirCadastros()) {
            $propostasResumo = [
                'enviadas' => Proposal::count(),
                'aguardando' => Proposal::where('status', Proposal::STATUS_AGUARDANDO)->count(),
                'aprovadas' => Proposal::where('status', Proposal::STATUS_APROVADA)->count(),
                'rejeitadas' => Proposal::where('status', Proposal::STATUS_REJEITADA)->count(),
            ];
        }

        $minhasTarefas = ProjectTask::query()
            ->where('responsavel_user_id', $user->id)
            ->whereIn('status', [ProjectTask::STATUS_PENDENTE, ProjectTask::STATUS_EM_ANDAMENTO])
            ->with('project.client')
            ->orderByRaw("CASE WHEN status = 'em_andamento' THEN 0 WHEN status = 'pendente' THEN 1 ELSE 2 END")
            ->orderBy('ordem')
            ->limit(15)
            ->get();

        $alertasNaoLidas = $user->unreadAlerts()->count();

        return view('dashboard', compact('propostasResumo', 'minhasTarefas', 'alertasNaoLidas'));
    }
}
