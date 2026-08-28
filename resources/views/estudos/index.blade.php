@extends('layouts.app')

@section('title', 'Estudos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Estudos Registrados</h1>
        <a href="{{ route('estudos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Novo Estudo
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($estudos->isEmpty())
                <p class="text-muted p-3 mb-0">Nenhum estudo registrado ainda.
                    <a href="{{ route('estudos.create') }}">Registre o primeiro aqui.</a>
                </p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Data</th>
                                <th>Tema</th>
                                <th>Tipo</th>
                                <th>Duração</th>
                                <th>Descrição</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($estudos as $estudo)
                                <tr>
                                    <td>{{ $estudo->dia_estudo->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('temas.show', $estudo->tema) }}" class="text-decoration-none">
                                            {{ $estudo->tema->nome_tema }}
                                        </a>
                                    </td>
                                    <td><span class="badge bg-light text-dark">{{ $estudo->tipo }}</span></td>
                                    <td>{{ $estudo->duracao_minutos }} min</td>
                                    <td class="text-muted">{{ Str::limit($estudo->descricao, 40) }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('estudos.show', $estudo) }}" class="btn btn-sm btn-outline-primary" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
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
