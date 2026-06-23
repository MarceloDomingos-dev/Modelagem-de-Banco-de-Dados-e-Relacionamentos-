<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistaController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// Cadastro de artistas.
Route::get('/artistas/criar', [ArtistaController::class, 'create'])->name('artistas.create');
Route::post('/artistas', [ArtistaController::class, 'store'])->name('artistas.store');

// Cadastro e visualização de álbuns vinculados a artistas.
Route::get('/albuns', [AlbumController::class, 'index'])->name('albums.index');
Route::get('/albuns/criar', [AlbumController::class, 'create'])->name('albums.create');
Route::post('/albuns', [AlbumController::class, 'store'])->name('albums.store');
