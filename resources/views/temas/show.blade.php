@extends('layouts.app')

@section('title', $tema->nome_tema)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('temas.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            <h1 class="h3 mb-0">{{ $tema->nome_tema }}</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('estudos.create', ['tema_id' => $tema->id]) }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Registrar Estudo
            </a>
            <a href="{{ route('temas.edit', $tema) }}" class="btn btn-outline-warning">
                <i class="bi bi-pencil"></i> Editar
            </a>
        </div>
    </div>

    @if ($tema->descricao_tema)
        <p class="text-muted">{{ $tema->descricao_tema }}</p>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card text-bg-primary shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Total de Estudos</h6>
                            <h2 class="mb-0">{{ $tema->estudos->count() }}</h2>
                        </div>
                        <i class="bi bi-journal-richtext" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-bg-success shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Tempo Total</h6>
                            <h2 class="mb-0">{{ floor($totalMinutos / 60) }}h {{ $totalMinutos % 60 }}m</h2>
                        </div>
                        <i class="bi bi-clock-history" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Histórico de Estudos</h5>
        </div>
        <div class="card-body p-0">
            @if ($tema->estudos->isEmpty())
                <p class="text-muted p-3 mb-0">Nenhum estudo registrado para este tema.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Data</th>
                                <th>Tipo</th>
                                <th>Duração</th>
                                <th>Descrição</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tema->estudos as $estudo)
                                <tr>
                                    <td>{{ $estudo->dia_estudo->format('d/m/Y') }}</td>
                                    <td><span class="badge bg-light text-dark">{{ $estudo->tipo }}</span></td>
                                    <td>{{ $estudo->duracao_minutos }} min</td>
                                    <td class="text-muted">{{ Str::limit($estudo->descricao, 40) }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('estudos.edit', $estudo) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('estudos.destroy', $estudo) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Excluir este estudo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
