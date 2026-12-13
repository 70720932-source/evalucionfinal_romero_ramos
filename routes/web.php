<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OfertaController;
use App\Http\Controllers\PostulacionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/ofertas');

// Visitantes
Route::middleware('guest')->group(function () {
    Route::view('/registro', 'auth.registro')->name('registro');
    Route::post('/registro', [AuthController::class, 'registrar']);
    Route::view('/ingresar', 'auth.login')->name('login');
    Route::post('/ingresar', [AuthController::class, 'ingresar'])->middleware('throttle:5,1');
});

// Públicas
Route::get('/ofertas', [OfertaController::class, 'index'])->name('ofertas.index');
Route::get('/ofertas/{oferta}', [OfertaController::class, 'show'])->whereNumber('oferta')->name('ofertas.show');

Route::middleware('auth')->group(function () {
    Route::post('/salir', [AuthController::class, 'salir'])->name('salir');

    // Contratista: CRUD de ofertas y revisión de postulantes
    Route::middleware('rol:contratista')->group(function () {
        Route::resource('ofertas', OfertaController::class)->except(['index', 'show']);
        Route::get('/mis-ofertas', [OfertaController::class, 'mias'])->name('ofertas.mias');
        Route::patch('/postulaciones/{postulacion}/estado', [PostulacionController::class, 'estado'])->name('postulaciones.estado');
    });

    // Trabajador: CRUD de sus postulaciones
    Route::middleware('rol:trabajador')->group(function () {
        Route::get('/mis-postulaciones', [PostulacionController::class, 'index'])->name('postulaciones.index');
        Route::post('/ofertas/{oferta}/postular', [PostulacionController::class, 'store'])->name('postulaciones.store');
        Route::get('/postulaciones/{postulacion}/editar', [PostulacionController::class, 'edit'])->name('postulaciones.edit');
        Route::put('/postulaciones/{postulacion}', [PostulacionController::class, 'update'])->name('postulaciones.update');
        Route::delete('/postulaciones/{postulacion}', [PostulacionController::class, 'destroy'])->name('postulaciones.destroy');
    });
});
