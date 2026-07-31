<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServicioController;
use Illuminate\Support\Facades\Route;

// Ruta principal - muestra el login
Route::get('/', [AuthController::class, 'showLogin'])->name('home');

// Ruta para procesar el login
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Ruta para logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Rutas protegidas para servicios
Route::middleware('auth')->group(function () {
    Route::resource('servicios', ServicioController::class);
});