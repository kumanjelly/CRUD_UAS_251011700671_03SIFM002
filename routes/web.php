<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sedang-tayang', [HomeController::class, 'film'])->name('film.index');
Route::get('/tentang-kami', [HomeController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');
Route::get('/film/{film}', [HomeController::class, 'show'])->name('film.detail');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.process')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Backend (wajib login)
Route::middleware('auth')->group(function () {
    Route::get('films/export-pdf', [FilmController::class, 'exportPdf'])->name('films.pdf');
    Route::get('/film/{film}', [HomeController::class, 'show'])->name('film.detail');
    Route::resource('films', FilmController::class);
});