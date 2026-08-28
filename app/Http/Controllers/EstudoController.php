<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEstudoRequest;
use App\Http\Requests\UpdateEstudoRequest;
use App\Models\Estudo;
use App\Models\Tema;

class EstudoController extends Controller
{
    /**
     * Exibe a listagem de todos os estudos cadastrados.
     */
    public function index()
    {
        $estudos = Estudo::with('tema')->orderBy('dia_estudo', 'desc')->get();

        return view('estudos.index', compact('estudos'));
    }

    /**
     * Exibe o formulário de cadastro de novo estudo.
     */
    public function create()
    {
        // Busca todos os temas ordenados pelo nome para carregar no select da view
        $temas = Tema::orderBy('nome_tema', 'asc')->get();
        $temaSelecionado = request()->query('tema_id');

        return view('estudos.create', compact('temas', 'temaSelecionado'));
    }

    /**
     * Salva um novo registro de estudo no banco de dados.
     */
    public function store(StoreEstudoRequest $request)
    {
        Estudo::create($request->validated());

        return redirect()->route('estudos.index')
            ->with('success', 'Registro de estudo salvo com sucesso!');
    }

    /**
     * Exibe os detalhes de um estudo específico.
     */
    public function show(Estudo $estudo)
    {
        $estudo->load('tema');

        return view('estudos.show', compact('estudo'));
    }

    /**
     * Exibe o formulário de edição de um estudo existente.
     */
    public function edit(Estudo $estudo)
    {
        $temas = Tema::orderBy('nome_tema', 'asc')->get();

        return view('estudos.edit', compact('estudo', 'temas'));
    }

    /**
     * Atualiza os dados do registro de estudo no banco de dados.
     */
    public function update(UpdateEstudoRequest $request, Estudo $estudo)
    {
        $estudo->update($request->validated());

        return redirect()->route('estudos.index')
            ->with('success', 'Registro de estudo atualizado com sucesso!');
    }

    /**
     * Exclui o registro de estudo.
     */
    public function destroy(Estudo $estudo)
    {
        $estudo->delete();

        return redirect()->route('estudos.index')
            ->with('success', 'Registro de estudo removido com sucesso!');
    }
}
