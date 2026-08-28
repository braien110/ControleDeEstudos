@extends('layouts.app')

@section('title', 'Novo Tema')

@section('content')
    <h1 class="h3 mb-4">Novo Tema</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('temas.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-6">
                    <label for="nome_tema" class="form-label">Nome do Tema <span class="text-danger">*</span></label>
                    <input type="text" name="nome_tema" id="nome_tema"
                           class="form-control @error('nome_tema') is-invalid @enderror"
                           value="{{ old('nome_tema') }}" required>
                    @error('nome_tema')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="descricao_tema" class="form-label">Descrição</label>
                    <textarea name="descricao_tema" id="descricao_tema" rows="4"
                              class="form-control @error('descricao_tema') is-invalid @enderror"
                              placeholder="Descrição opcional do tema">{{ old('descricao_tema') }}</textarea>
                    @error('descricao_tema')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Salvar
                    </button>
                    <a href="{{ route('temas.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
