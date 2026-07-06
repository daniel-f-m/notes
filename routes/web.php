<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\PlayerNotesController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/players');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/players', [PlayerController::class, 'index'])->name('players.index');
    Route::get('/players/{player}/notes', PlayerNotesController::class)->name('players.notes');
});
