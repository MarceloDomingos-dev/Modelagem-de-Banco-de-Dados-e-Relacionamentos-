<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Catálogo Musical' }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="container nav-content">
            <a class="brand" href="{{ route('home') }}">🎵 Catálogo Musical</a>

            <nav class="navigation" aria-label="Navegação principal">
                <a href="{{ route('home') }}">Início</a>
                <a href="{{ route('artistas.create') }}">Cadastrar artista</a>
                <a href="{{ route('albums.create') }}">Cadastrar álbum</a>
                <a href="{{ route('albums.index') }}">Ver álbuns</a>
            </nav>
        </div>
    </header>

    <main class="container page-content">
        @if (session('sucesso'))
            <div class="alert success" role="status">{{ session('sucesso') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error" role="alert">
                <strong>Revise os campos abaixo:</strong>
                <ul>
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
