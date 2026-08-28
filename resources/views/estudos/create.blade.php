@extends('layouts.app')

@section('title', 'Novo Estudo')

@section('content')
    <h1 class="h3 mb-4">Registrar Estudo</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('estudos.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-6">
                    <label for="tema_id" class="form-label">Tema <span class="text-danger">*</span></label>
                    <select name="tema_id" id="tema_id"
                            class="form-select @error('tema_id') is-invalid @enderror" required>
                        <option value="">Selecione um tema...</option>
                        @foreach ($temas as $tema)
                            <option value="{{ $tema->id }}"
                                {{ old('tema_id', $temaSelecionado) == $tema->id ? 'selected' : '' }}>
                                {{ $tema->nome_tema }}
                            </option>
                        @endforeach
                    </select>
                    @error('tema_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if ($temas->isEmpty())
                        <div class="form-text text-warning">
                            Nenhum tema cadastrado. <a href="{{ route('temas.create') }}">Crie um tema primeiro.</a>
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label for="dia_estudo" class="form-label">Data do Estudo <span class="text-danger">*</span></label>
                    <input type="date" name="dia_estudo" id="dia_estudo"
                           class="form-control @error('dia_estudo') is-invalid @enderror"
                           value="{{ old('dia_estudo', date('Y-m-d')) }}" required>
                    @error('dia_estudo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="duracao_minutos" class="form-label">Duração (min) <span class="text-danger">*</span></label>
                    <input type="number" name="duracao_minutos" id="duracao_minutos" min="1"
                           class="form-control @error('duracao_minutos') is-invalid @enderror"
                           value="{{ old('duracao_minutos') }}" required>
                    @error('duracao_minutos')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                    <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                        @foreach (['Teoria', 'Prática', 'Revisão', 'Exercícios', 'Prova'] as $tipo)
                            <option value="{{ $tipo }}" {{ old('tipo') == $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                        @endforeach
                    </select>
                    @error('tipo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="descricao" class="form-label">Descrição</label>
                    <input type="text" name="descricao" id="descricao"
                           class="form-control @error('descricao') is-invalid @enderror"
                           value="{{ old('descricao') }}" placeholder="Opcional">
                    @error('descricao')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Salvar
                    </button>
                    <a href="{{ route('estudos.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
