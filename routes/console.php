<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('sobre-projeto', function (): void {
    $this->comment('Projeto da atividade: relacionamento 1:N entre Artistas e Álbuns.');
})->purpose('Exibe uma mensagem sobre o projeto');
