<?php

namespace App\Http\Controllers;

use App\Models\Estudo;
use App\Models\Tema;
use Illuminate\Http\Request;

class HistoricoController extends Controller
{
    /**
     * Exibe o histórico com filtros e estatísticas dos estudos.
     */
    public function index(Request $request)
    {
        $query = Estudo::with('tema');

        if ($request->filled('data_inicio')) {
            $query->whereDate('dia_estudo', '>=', $request->data_inicio);
        }

        if ($request->filled('data_fim')) {
            $query->whereDate('dia_estudo', '<=', $request->data_fim);
        }

        if ($request->filled('tema_id')) {
            $query->where('tema_id', $request->tema_id);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        $estudos = $query->orderBy('dia_estudo', 'desc')->get();

        $temas = Tema::orderBy('nome_tema', 'asc')->get();
        $filtros = $request->only(['data_inicio', 'data_fim', 'tema_id', 'tipo']);

        $totalEstudos = $estudos->count();
        $totalMinutos = $estudos->sum('duracao_minutos');

        $resumoPorTema = $estudos->groupBy('tema_id')->map(function ($grupo) {
            return [
                'tema' => $grupo->first()->tema->nome_tema ?? 'Sem tema',
                'estudos' => $grupo->count(),
                'minutos' => $grupo->sum('duracao_minutos'),
            ];
        })->sortByDesc('minutos');

        $resumoPorTipo = $estudos->groupBy('tipo')->map(function ($grupo) {
            return [
                'tipo' => $grupo->first()->tipo,
                'estudos' => $grupo->count(),
                'minutos' => $grupo->sum('duracao_minutos'),
            ];
        })->sortByDesc('minutos');

        $periodo = null;

        if ($request->filled('data_inicio') || $request->filled('data_fim')) {
            $periodo = ($request->data_inicio ?? 'início')
                . ' até '
                . ($request->data_fim ?? 'hoje');
        }

        return view('historico.index', compact(
            'estudos',
            'temas',
            'filtros',
            'totalEstudos',
            'totalMinutos',
            'resumoPorTema',
            'resumoPorTipo',
            'periodo'
        ));
    }
}