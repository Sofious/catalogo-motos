<?php

use App\Http\Controllers\PartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('repuesto.index');
});

Route::get('/repuesto', [PartController::class, 'index'])->name('repuesto.index');
Route::get('/repuesto/crear', [PartController::class, 'create'])->name('repuesto.create');
Route::post('/repuesto', [PartController::class, 'store'])->name('repuesto.store');
Route::get('/repuesto/{id}', [PartController::class, 'show'])->name('repuesto.show');
Route::get('/repuesto/{id}/editar', [PartController::class, 'edit'])->name('repuesto.edit');
Route::put('/repuesto/{id}', [PartController::class, 'update'])->name('repuesto.update');
Route::get('/repuesto/{id}/eliminar', [PartController::class, 'eliminar'])->name('repuesto.eliminar');
Route::delete('/repuesto/{id}', [PartController::class, 'destroy'])->name('repuesto.destroy');
