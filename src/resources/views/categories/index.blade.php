@extends('layouts.app')

@section('title', 'Categorias')

@section('content')

    <h1>Cadastrar Categoria</h1>

    <a href="{{ route('categories.create') }}" class="btn">Criar categoria</a>
    
    @if ($categories->isEmpty())
        <p style="margin-top: 18px; font-size: 14px; color: #6b7280;">
            Nenhuma categoria cadastrada.
        </p>
    @else
        <h1>Categorias cadastradas</h1>

        <ul class="list">
            @foreach ($categories as $cat)
                <li class="list-item">
                    <div>
                        <div class="cat-main">{{ $cat->nome }}</div>
                        @if($cat->descricao)
                            <div class="cat-desc">{{ $cat->descricao }}</div>
                        @endif
                    </div>

                    <div class="item-actions">
                        <a href="{{ route('categories.edit', $cat->id) }}">Editar</a>

                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary">Excluir</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

@endsection