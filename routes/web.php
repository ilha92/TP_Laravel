<?php

use App\Http\Controllers\CinemaController;
use App\Http\Controllers\SeanceController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/films');

Route::get('/films', [CinemaController::class, 'films'])->name('films');
Route::get('/film/{id}', [CinemaController::class, 'film'])->name('film');

Route::get('/genres', [CinemaController::class, 'genres'])->name('genres');
Route::get('/genre/{id}', [CinemaController::class, 'genre'])->name('genre');

Route::get('/distributeurs', [CinemaController::class, 'distributeurs'])->name('distributeurs');
Route::get('/distributeur/{id}', [CinemaController::class, 'distributeur'])->name('distributeur');

Route::get('/seances', [SeanceController::class, 'index'])->name('seances');
Route::get('/seance/create', [SeanceController::class, 'create'])->name('seance.create');
Route::post('/seance', [SeanceController::class, 'store'])->name('seance.store');
