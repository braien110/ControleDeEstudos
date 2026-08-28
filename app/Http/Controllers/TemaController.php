<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTemaRequest;
use App\Http\Requests\UpdateTemaRequest;
use App\Models\Tema;

class TemaController extends Controller
{
    /**
     * Exibe a listagem de todos os temas com a contagem de estudos.
     */
    public function index()
    {
        // Busca os temas ordenados pelo mais recente, trazendo a quantidade de estudos cadastrados
        $temas = Tema::withCount('estudos')->latest()->get();

        return view('temas.index', compact('temas'));
    }

    /**
     * Exibe o formulário de criação de um novo tema.
     */
    public function create()
    {
        return view('temas.create');
    }

    /**
     * Salva um novo tema no banco de dados.
     */
    public function store(StoreTemaRequest $request)
    {
        Tema::create($request->validated());

        return redirect()->route('temas.index')
            ->with('success', 'Tema criado com sucesso!');
    }

    /**
     * Exibe os detalhes do tema, incluindo o histórico de estudos e o tempo total.
     */
    public function show(Tema $tema)
    {
        // Carrega os estudos ordenados por data
        $tema->load(['estudos' => function ($query) {
            $query->orderBy('dia_estudo', 'desc');
        }]);

        // Calcula a soma total dos minutos estudados neste tema
        $totalMinutos = $tema->estudos->sum('duracao_minutos');

        return view('temas.show', compact('tema', 'totalMinutos'));
    }

    /**
     * Exibe o formulário de edição de um tema existente.
     */
    public function edit(Tema $tema)
    {
        return view('temas.edit', compact('tema'));
    }

    /**
     * Atualiza os dados do tema no banco de dados.
     */
    public function update(UpdateTemaRequest $request, Tema $tema)
    {
        $tema->update($request->validated());

        return redirect()->route('temas.index')
            ->with('success', 'Tema atualizado com sucesso!');
    }

    /**
     * Remove o tema (e seus estudos associados em cascata).
     */
    public function destroy(Tema $tema)
    {
        $tema->delete();

        return redirect()->route('temas.index')
            ->with('success', 'Tema e seus históricos excluídos com sucesso!');
    }
}
