<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('repuesto.index');
});

// Catálogo público
Route::get('/repuesto', [PartController::class, 'index'])->name('repuesto.index');

// Acceso
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Administración: solo usuarios autenticados.
// Las rutas literales van antes de /repuesto/{id} para que no las capture.
Route::middleware('auth')->group(function () {
    Route::get('/repuesto/crear', [PartController::class, 'create'])->name('repuesto.create');
    Route::post('/repuesto', [PartController::class, 'store'])->name('repuesto.store');
    Route::get('/repuesto/{id}/editar', [PartController::class, 'edit'])->name('repuesto.edit');
    Route::put('/repuesto/{id}', [PartController::class, 'update'])->name('repuesto.update');
    Route::get('/repuesto/{id}/eliminar', [PartController::class, 'eliminar'])->name('repuesto.eliminar');
    Route::delete('/repuesto/{id}', [PartController::class, 'destroy'])->name('repuesto.destroy');
});

// Detalle público (siempre al final)
Route::get('/repuesto/{id}', [PartController::class, 'show'])->name('repuesto.show');
