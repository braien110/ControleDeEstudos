@extends('layouts.app')

@section('title', 'Histórico')

@push('styles')
    <style>
        @media print {
            .navbar,
            .no-print,
            footer {
                display: none !important;
            }

            body {
                background: #fff !important;
            }

            main.container {
                max-width: 100% !important;
                padding: 0 !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
                break-inside: avoid;
            }

            .card-header {
                background: #f8f9fa !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-only {
                display: block !important;
            }

            .progress {
                display: block;
                height: auto !important;
                background: transparent !important;
            }

            .progress-bar {
                display: inline-block;
                padding: .25rem 0;
                width: auto !important;
                background: transparent !important;
                color: #212529 !important;
                font-weight: 600;
            }

            table.table {
                font-size: .85rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 class="h3 mb-0">Histórico de Estudos</h1>
        <button onclick="window.print()" class="btn btn-success no-print">
            <i class="bi bi-file-earmark-pdf"></i> Gerar PDF
        </button>
    </div>

    <div class="alert alert-success d-none print-only">
        <h4 class="mb-1">Relatório de Estudos - Controle de Estudos</h4>
        <div class="small">
            Gerado em {{ now()->format('d/m/Y H:i') }}
            @if ($periodo)
                | Período: {{ $periodo }}
            @endif
            @if (isset($filtros['tema_id']))
                | Tema:
                {{ optional($temas->firstWhere('id', $filtros['tema_id']))->nome_tema ?? 'Selecionado' }}
            @endif
            @if (isset($filtros['tipo']))
                | Tipo: {{ $filtros['tipo'] }}
            @endif
        </div>
    </div>

    <div class="card shadow-sm mb-4 no-print">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtros</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('historico') }}" method="GET" class="row g-3">
                <div class="col-sm-6 col-md-3">
                    <label for="data_inicio" class="form-label">Data Início</label>
                    <input type="date" name="data_inicio" id="data_inicio" class="form-control"
                           value="{{ $filtros['data_inicio'] ?? '' }}">
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="data_fim" class="form-label">Data Fim</label>
                    <input type="date" name="data_fim" id="data_fim" class="form-control"
                           value="{{ $filtros['data_fim'] ?? '' }}">
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="tema_id" class="form-label">Tema</label>
                    <select name="tema_id" id="tema_id" class="form-select">
                        <option value="">Todos os temas</option>
                        @foreach ($temas as $tema)
                            <option value="{{ $tema->id }}"
                                {{ ($filtros['tema_id'] ?? '') == $tema->id ? 'selected' : '' }}>
                                {{ $tema->nome_tema }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="tipo" class="form-label">Tipo</label>
                    <select name="tipo" id="tipo" class="form-select">
                        <option value="">Todos os tipos</option>
                        @foreach (['Teoria', 'Prática', 'Revisão', 'Exercícios', 'Prova'] as $tipo)
                            <option value="{{ $tipo }}" {{ ($filtros['tipo'] ?? '') == $tipo ? 'selected' : '' }}>
                                {{ $tipo }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                    <a href="{{ route('historico') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Limpar
                    </a>
                </div>
            </form>
        </div>
    </div>

    @if ($estudos->isEmpty())
        <div class="card no-print">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-inbox d-block mb-2" style="font-size: 3rem;"></i>
                Nenhum estudo encontrado para os filtros selecionados.
            </div>
        </div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card text-bg-primary shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Estudos</h6>
                            <h2 class="mb-0">{{ $totalEstudos }}</h2>
                        </div>
                        <i class="bi bi-journal-richtext" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card text-bg-success shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Tempo Total</h6>
                            <h2 class="mb-0">{{ floor($totalMinutos / 60) }}h {{ $totalMinutos % 60 }}m</h2>
                        </div>
                        <i class="bi bi-clock-history" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card text-bg-warning shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Média</h6>
                            <h2 class="mb-0">{{ $totalEstudos ? floor($totalMinutos / $totalEstudos) : 0 }}m</h2>
                        </div>
                        <i class="bi bi-bar-chart-fill" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card text-bg-info text-white shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Período</h6>
                            <h2 class="mb-0 fs-5">{{ $periodo ?? 'Todos' }}</h2>
                        </div>
                        <i class="bi bi-calendar-range" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="bi bi-folder2-open"></i> Tempo por Tema</h6>
                    </div>
                    <div class="card-body">
                        @foreach ($resumoPorTema as $item)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small">
                                    <span class="text-truncate">{{ $item['tema'] }}</span>
                                    <span>{{ $item['estudos'] }} estudo(s) - {{ $item['minutos'] }} min</span>
                                </div>
                                <div class="progress" style="height: 8px;" role="progressbar"
                                     aria-valuenow="{{ $totalMinutos ? round(($item['minutos'] / $totalMinutos) * 100) : 0 }}"
                                     aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-primary"
                                         style="width: {{ $totalMinutos ? ($item['minutos'] / $totalMinutos) * 100 : 0 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="bi bi-tags"></i> Distribuição por Tipo</h6>
                    </div>
                    <div class="card-body">
                        @foreach ($resumoPorTipo as $item)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small">
                                    <span>{{ $item['tipo'] }}</span>
                                    <span>
                                        {{ $totalMinutos ? round(($item['minutos'] / $totalMinutos) * 100) : 0 }}%
                                        ({{ $item['minutos'] }} min)
                                    </span>
                                </div>
                                <div class="progress" style="height: 8px;" role="progressbar"
                                     aria-valuenow="{{ $totalMinutos ? round(($item['minutos'] / $totalMinutos) * 100) : 0 }}"
                                     aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-success"
                                         style="width: {{ $totalMinutos ? ($item['minutos'] / $totalMinutos) * 100 : 0 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="mb-0"><i class="bi bi-list-ul"></i> Estudos Filtrados</h6>
                <span class="badge bg-secondary">{{ $totalEstudos }} registro(s)</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Data</th>
                                <th>Tema</th>
                                <th>Tipo</th>
                                <th>Duração</th>
                                <th class="d-none d-md-table-cell">Descrição</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($estudos as $estudo)
                                <tr>
                                    <td>{{ $estudo->dia_estudo->format('d/m/Y') }}</td>
                                    <td>{{ $estudo->tema->nome_tema ?? 'Sem tema' }}</td>
                                    <td><span class="badge bg-light text-dark">{{ $estudo->tipo }}</span></td>
                                    <td>{{ $estudo->duracao_minutos }} min</td>
                                    <td class="text-muted d-none d-md-table-cell">
                                        {{ $estudo->descricao ? Str::limit($estudo->descricao, 50) : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="3">Total</td>
                                <td>{{ $totalMinutos }} min</td>
                                <td class="d-none d-md-table-cell"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection