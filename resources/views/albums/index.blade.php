@extends('layouts.app', ['title' => 'Álbuns cadastrados'])

@section('content')
    <section class="list-page">
        <div class="title-row">
            <div>
                <span class="eyebrow">Consulta</span>
                <h1>Álbuns cadastrados</h1>
                <p class="subtitle">Cada álbum é exibido com o artista ao qual pertence.</p>
            </div>
            <a class="button primary" href="{{ route('albums.create') }}">Novo álbum</a>
        </div>

        @if ($albums->isEmpty())
            <div class="empty-state">
                <h2>Nenhum álbum cadastrado ainda.</h2>
                <p>Cadastre um artista e, em seguida, crie o primeiro álbum vinculado a ele.</p>
                <a class="button secondary" href="{{ route('albums.create') }}">Cadastrar álbum</a>
            </div>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Álbum</th>
                            <th>Artista</th>
                            <th>Ano de lançamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($albums as $album)
                            <tr>
                                <td>{{ $album->titulo }}</td>
                                <td>{{ $album->artista->nome }}</td>
                                <td>{{ $album->ano_lancamento ?? 'Não informado' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
