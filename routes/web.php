<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WallController;
use App\Http\Controllers\CinemaController;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Message;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    // routes du controller CinemaController
    Route::get('/films', [CinemaController::class, 'films'])
    ->name('films');
    Route::get('/film/{id}', [CinemaController::class, 'film'])
    ->name('film');

    Route::get('/genres', [CinemaController::class, 'genres'])
    ->name('genres');
    Route::get('/genre/{id}', [CinemaController::class, 'genre'])
    ->name('genre');

    Route::get('/distributeurs', [CinemaController::class, 'distributeurs'])
    ->name('distributeurs');
    Route::get('/distributeur/{id}', [CinemaController::class, 'distributeur'])
    ->name('distributeur');

    Route::get('/films', [CinemaController::class, 'films'])
    ->name('films');
    Route::get('/film/{id}', [CinemaController::class, 'film'])
    ->name('film');
    // routes du controller WallController
    Route::get('/dashboard', [WallController::class, 'dashboard'])
    ->name('dashboard');
    coRoute::post('/postMessage', [WallController::class, 'postMessage'])
    ->name('postMessage');
    Route::get('/deleteMessage/{id}', [WallController::class, 'deleteMessage'])
    ->name('deleteMessage');
    Route::get('/formUpdateMessage/{id}', [WallController::class, 'formUpdateMessage'])
    ->name('formUpdateMessage');
    Route::post('/updateMessage', [WallController::class, 'updateMessage'])
    ->name('updateMessage');
    //
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
