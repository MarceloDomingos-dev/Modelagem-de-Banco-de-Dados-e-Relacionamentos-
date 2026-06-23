<?php

namespace App\Http\Controllers;

use App\Models\Artista;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtistaController extends Controller
{
    /**
     * Exibe o formulário de cadastro de artista.
     */
    public function create(): View
    {
        return view('artistas.create');
    }

    /**
     * Valida e salva um novo artista.
     */
    public function store(Request $request): RedirectResponse
    {
        $dadosValidados = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'genero_musical' => ['nullable', 'string', 'max:80'],
        ]);

        Artista::create($dadosValidados);

        return redirect()
            ->route('artistas.create')
            ->with('sucesso', 'Artista cadastrado com sucesso. Agora ele já pode ser selecionado no cadastro de álbuns.');
    }
}
