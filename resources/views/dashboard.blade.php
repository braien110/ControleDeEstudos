@extends('layouts.app')

@section('title', 'Painel')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Painel de Estudos</h1>
        <div>
            <a href="{{ route('estudos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Novo Estudo
            </a>
            <a href="{{ route('temas.create') }}" class="btn btn-outline-primary">
                <i class="bi bi-folder-plus"></i> Novo Tema
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-bg-primary shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Total de Estudos</h6>
                            <h2 class="mb-0">{{ $totalEstudos }}</h2>
                        </div>
                        <i class="bi bi-journal-richtext" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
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
        <div class="col-md-4">
            <div class="card text-bg-info text-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Temas Cadastrados</h6>
                            <h2 class="mb-0">{{ $totalTemas }}</h2>
                        </div>
                        <i class="bi bi-folder2-open" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Últimos Estudos</h5>
        </div>
        <div class="card-body p-0">
            @if ($ultimosEstudos->isEmpty())
                <p class="text-muted p-3 mb-0">Nenhum estudo registrado ainda.</p>
            @else
                <ul class="list-group list-group-flush">
                    @foreach ($ultimosEstudos as $estudo)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $estudo->tema->nome_tema ?? 'Sem tema' }}</strong>
                                <span class="badge bg-light text-dark ms-2">{{ $estudo->tipo }}</span>
                                @if ($estudo->descricao)
                                    <div class="text-muted small">{{ $estudo->descricao }}</div>
                                @endif
                            </div>
                            <div class="text-end">
                                <div>{{ $estudo->dia_estudo->format('d/m/Y') }}</div>
                                <div class="badge bg-success">{{ $estudo->duracao_minutos }} min</div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
