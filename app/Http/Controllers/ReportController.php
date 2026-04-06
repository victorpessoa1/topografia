<?php

namespace App\Http\Controllers;

use App\Models\ProjectTask;
use App\Models\Proposal;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:administrador,gerente');
    }

    public function propostas(): View
    {
        $totais = [
            'enviadas' => Proposal::count(),
            'aguardando' => Proposal::where('status', Proposal::STATUS_AGUARDANDO)->count(),
            'aprovadas' => Proposal::where('status', Proposal::STATUS_APROVADA)->count(),
            'rejeitadas' => Proposal::where('status', Proposal::STATUS_REJEITADA)->count(),
        ];

        return view('reports.propostas', compact('totais'));
    }

    public function tempos(): View
    {
        $tasks = ProjectTask::query()
            ->where('status', ProjectTask::STATUS_CONCLUIDA)
            ->whereNotNull('data_inicio')
            ->whereNotNull('data_fim')
            ->with(['responsavel:id,name,departamento', 'defaultTask:id,nome'])
            ->get();

        $porFuncionario = $tasks
            ->groupBy('responsavel_user_id')
            ->map(function (Collection $group) {
                $first = $group->first();

                return (object) [
                    'responsavel' => $first->responsavel,
                    'total_minutos' => $group->sum(fn (ProjectTask $t) => $t->duracao_minutos ?? 0),
                ];
            })
            ->sortByDesc('total_minutos')
            ->values();

        $porDepartamento = $tasks
            ->groupBy(fn (ProjectTask $t) => $t->responsavel?->departamento ?? '(sem departamento)')
            ->map(fn (Collection $group, $dept) => (object) [
                'departamento' => $dept,
                'total_minutos' => $group->sum(fn (ProjectTask $t) => $t->duracao_minutos ?? 0),
            ])
            ->sortBy('departamento')
            ->values();

        $porTipo = $tasks
            ->groupBy(fn (ProjectTask $t) => $t->tipoRelatorio())
            ->map(fn (Collection $group, $tipo) => (object) [
                'tipo' => $tipo,
                'total_minutos' => $group->sum(fn (ProjectTask $t) => $t->duracao_minutos ?? 0),
            ])
            ->sortByDesc('total_minutos')
            ->values();

        return view('reports.tempos', compact('porDepartamento', 'porFuncionario', 'porTipo'));
    }
}
