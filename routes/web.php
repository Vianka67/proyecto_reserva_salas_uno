<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Models\User;

// Rutas protegidas por roles (solo admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
});

// Rutas CRUD completas para usuarios (solo admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

// Rutas según rol
Route::get('/admin', function () {
    return view('dashboards.admin');
})->middleware(['auth', 'role:admin']);

Route::get('/docente', function () {
    return view('dashboards.docente');
})->middleware(['auth', 'role:docente']);

Route::get('/estudiante', function () {
    return view('dashboards.estudiante');
})->middleware(['auth', 'role:estudiante']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


// Perfil de usuario
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Ruta principal
Route::get('/', function () {
    return view('welcome');
});

// Rutas de autenticación (login, register, etc.)
require __DIR__.'/auth.php';
