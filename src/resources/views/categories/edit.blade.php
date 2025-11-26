@extends('layouts.app')

@section('title', 'Editar Categoria')

@section('content')

    <h1>Editar categoria</h1>
    <p class="subtitle">
        Atualize as informações da categoria selecionada.
    </p>

    <form method="POST" action="{{ route('categories.update', $category->id) }}">
        @csrf
        @method('PUT')

        <div class="field-group">
            <label>Nome da categoria:</label>
            <input type="text" name="nome" value="{{ old('nome', $category->nome) }}" required>
        </div>

        <div class="field-group">
            <label>Descrição (opcional):</label>
            <textarea name="descricao" rows="3">{{ old('descricao', $category->descricao) }}</textarea>
        </div>

        <button type="submit" class="btn">Salvar alterações</button>
    </form>

    <div style="margin-top: 16px;">
        <a href="{{ route('categories.index') }}" class="back-link">Voltar</a>
    </div>

@endsection