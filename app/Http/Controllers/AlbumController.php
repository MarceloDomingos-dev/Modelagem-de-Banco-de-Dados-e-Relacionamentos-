<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artista;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlbumController extends Controller
{
    /**
     * Exibe os álbuns já cadastrados junto de seus respectivos artistas.
     */
    public function index(): View
    {
        $albums = Album::query()
            ->with('artista')
            ->orderByDesc('id')
            ->get();

        return view('albums.index', compact('albums'));
    }

    /**
     * Exibe o formulário de cadastro de álbum carregando os artistas do banco.
     */
    public function create(): View
    {
        $artistas = Artista::query()
            ->orderBy('nome')
            ->get();

        return view('albums.create', compact('artistas'));
    }

    /**
     * Valida e salva um novo álbum vinculado ao artista escolhido.
     */
    public function store(Request $request): RedirectResponse
    {
        $dadosValidados = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'ano_lancamento' => ['nullable', 'integer', 'min:1900', 'max:'.now()->year],
            'artista_id' => ['required', 'integer', 'exists:artistas,id'],
        ]);

        Album::create($dadosValidados);

        return redirect()
            ->route('albums.index')
            ->with('sucesso', 'Álbum cadastrado e vinculado ao artista com sucesso.');
    }
}
