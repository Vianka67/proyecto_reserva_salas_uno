<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Ruta de bienvenida (sin autenticación)
Route::get('/', function () {
    return view('welcome');
});

// Rutas de autenticación (proporcionadas por Laravel)
Auth::routes();

// Ruta del dashboard (protegida por autenticación)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Otras rutas protegidas...
});

// Si estás usando Laravel 8+ con Jetstream o Breeze, las rutas de auth pueden ser diferentes