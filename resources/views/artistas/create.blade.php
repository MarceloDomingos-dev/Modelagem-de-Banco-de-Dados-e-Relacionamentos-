@extends('layouts.app', ['title' => 'Cadastrar artista'])

@section('content')
    <section class="form-page">
        <span class="eyebrow">Cadastro</span>
        <h1>Cadastrar artista</h1>
        <p class="subtitle">Preencha os dados abaixo para disponibilizar o artista no formulário de álbuns.</p>

        <form class="form-card" action="{{ route('artistas.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="nome">Nome do artista <span aria-hidden="true">*</span></label>
                <input
                    id="nome"
                    name="nome"
                    type="text"
                    value="{{ old('nome') }}"
                    maxlength="120"
                    required
                    autofocus
                >
            </div>

            <div class="field">
                <label for="genero_musical">Gênero musical</label>
                <input
                    id="genero_musical"
                    name="genero_musical"
                    type="text"
                    value="{{ old('genero_musical') }}"
                    maxlength="80"
                    placeholder="Ex.: Rock, Pop, MPB"
                >
            </div>

            <div class="form-actions">
                <a class="button secondary" href="{{ route('home') }}">Cancelar</a>
                <button class="button primary" type="submit">Salvar artista</button>
            </div>
        </form>
    </section>
@endsection
