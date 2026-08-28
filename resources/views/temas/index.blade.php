@extends('layouts.app')

@section('title', 'Temas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Temas de Estudo</h1>
        <a href="{{ route('temas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Novo Tema
        </a>
    </div>

    @if ($temas->isEmpty())
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-folder2-open d-block mb-2" style="font-size: 3rem;"></i>
                Nenhum tema cadastrado ainda.
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach ($temas as $tema)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('temas.show', $tema) }}" class="text-decoration-none">{{ $tema->nome_tema }}</a>
                            </h5>
                            <p class="card-text text-muted small">
                                {{ Str::limit($tema->descricao_tema ?? 'Sem descrição', 80) }}
                            </p>
                            <span class="badge bg-info text-white">{{ $tema->estudos_count }} estudo(s)</span>
                        </div>
                        <div class="card-footer bg-white d-flex justify-content-between">
                            <a href="{{ route('temas.show', $tema) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('temas.edit', $tema) }}" class="btn btn-outline-warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('temas.destroy', $tema) }}" method="POST"
                                      onsubmit="return confirm('Excluir este tema e todos os seus estudos?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
