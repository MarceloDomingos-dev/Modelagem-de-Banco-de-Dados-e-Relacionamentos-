@extends('layouts.app', ['title' => 'Cadastrar álbum'])

@section('content')
    <section class="form-page">
        <span class="eyebrow">Cadastro</span>
        <h1>Cadastrar álbum</h1>
        <p class="subtitle">Selecione o artista responsável pelo álbum para criar o relacionamento 1:N.</p>

        @if ($artistas->isEmpty())
            <div class="alert warning">
                Ainda não há artistas cadastrados. <a href="{{ route('artistas.create') }}">Cadastre um artista primeiro</a>.
            </div>
        @endif

        <form class="form-card" action="{{ route('albums.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="titulo">Título do álbum <span aria-hidden="true">*</span></label>
                <input
                    id="titulo"
                    name="titulo"
                    type="text"
                    value="{{ old('titulo') }}"
                    maxlength="150"
                    required
                    autofocus
                >
            </div>

            <div class="field">
                <label for="ano_lancamento">Ano de lançamento</label>
                <input
                    id="ano_lancamento"
                    name="ano_lancamento"
                    type="number"
                    value="{{ old('ano_lancamento') }}"
                    min="1900"
                    max="{{ now()->year }}"
                    placeholder="Ex.: 2024"
                >
            </div>

            <div class="field">
                <label for="artista_id">Artista <span aria-hidden="true">*</span></label>
                <select id="artista_id" name="artista_id" required {{ $artistas->isEmpty() ? 'disabled' : '' }}>
                    <option value="">Selecione um artista</option>
                    @foreach ($artistas as $artista)
                        <option value="{{ $artista->id }}" @selected(old('artista_id') == $artista->id)>
                            {{ $artista->nome }}@if ($artista->genero_musical) — {{ $artista->genero_musical }}@endif
                        </option>
                    @endforeach
                </select>
                <small>Os artistas desta lista são carregados diretamente da tabela <code>artistas</code>.</small>
            </div>

            <div class="form-actions">
                <a class="button secondary" href="{{ route('home') }}">Cancelar</a>
                <button class="button primary" type="submit" {{ $artistas->isEmpty() ? 'disabled' : '' }}>Salvar álbum</button>
            </div>
        </form>
    </section>
@endsection
