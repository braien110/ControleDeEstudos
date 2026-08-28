@extends('layouts.app')

@section('title', 'Detalhes do Estudo')

@section('content')
    <a href="{{ route('estudos.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detalhes do Estudo</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('estudos.edit', $estudo) }}" class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <form action="{{ route('estudos.destroy', $estudo) }}" method="POST"
                          onsubmit="return confirm('Excluir este estudo?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i> Excluir
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Tema</dt>
                <dd class="col-sm-9">
                    <a href="{{ route('temas.show', $estudo->tema) }}">{{ $estudo->tema->nome_tema }}</a>
                </dd>

                <dt class="col-sm-3">Data</dt>
                <dd class="col-sm-9">{{ $estudo->dia_estudo->format('d/m/Y') }}</dd>

                <dt class="col-sm-3">Duração</dt>
                <dd class="col-sm-9">{{ $estudo->duracao_minutos }} minutos</dd>

                <dt class="col-sm-3">Tipo</dt>
                <dd class="col-sm-9"><span class="badge bg-light text-dark">{{ $estudo->tipo }}</span></dd>

                <dt class="col-sm-3">Descrição</dt>
                <dd class="col-sm-9">{{ $estudo->descricao ?? '—' }}</dd>
            </dl>
        </div>
    </div>
@endsection
