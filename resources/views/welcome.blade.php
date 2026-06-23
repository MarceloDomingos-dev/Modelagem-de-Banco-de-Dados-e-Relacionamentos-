@extends('layouts.app')

@section('content')
    <section class="hero">
        <span class="eyebrow">Atividade Laravel</span>
        <h1>Artistas e Álbuns</h1>
        <p>
            Projeto desenvolvido para demonstrar um relacionamento <strong>1:N</strong>:
            um artista pode possuir vários álbuns, e cada álbum pertence a um único artista.
        </p>

        <div class="actions">
            <a class="button primary" href="{{ route('artistas.create') }}">Cadastrar artista</a>
            <a class="button secondary" href="{{ route('albums.create') }}">Cadastrar álbum</a>
        </div>
    </section>

    <section class="cards">
        <article class="card">
            <h2>1. Cadastre um artista</h2>
            <p>Inclua o nome e, opcionalmente, o gênero musical.</p>
        </article>

        <article class="card">
            <h2>2. Cadastre um álbum</h2>
            <p>Escolha o artista na lista de seleção para criar o vínculo no banco de dados.</p>
        </article>

        <article class="card">
            <h2>3. Consulte o resultado</h2>
            <p>Veja os álbuns cadastrados junto de seus respectivos artistas.</p>
        </article>
    </section>
@endsection
