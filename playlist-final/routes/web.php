<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SongController;
use Illuminate\Support\Facades\Route;

// RUTA PRINCIPAL (/)
Route::get('/', [HomeController::class, 'index']);

// RUTAS CRUD
Route::resource('songs', SongController::class);

// ¡RUTA DE FAVORITO!

Route::patch('/songs/{song}/favorite', [SongController::class, 'favorite'])->name('songs.favorite');