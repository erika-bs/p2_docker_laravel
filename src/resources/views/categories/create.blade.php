@extends('layouts.app')

@section('title', 'Criar Categoria')

@section('content')

    <h1>Cadastro de categoria</h1>
    <p class="subtitle">
        Preencha os campos abaixo para cadastrar uma categoria.
    </p>

    <form method="POST" action="{{ route('categories.store') }}">
        @csrf

        <div class="field-group">
            <label>Nome da categoria:</label>
            <input type="text" name="nome" value="{{ old('nome') }}" required>
        </div>

        <div class="field-group">
            <label>Descrição (opcional):</label>
            <textarea name="descricao" rows="3">{{ old('descricao') }}</textarea>
        </div>

        <button type="submit" class="btn">Salvar categoria</button>
    </form>

    <div style="margin-top: 16px;">
        <a href="{{ route('categories.index') }}" class="back-link">Voltar</a>
    </div>

@endsection