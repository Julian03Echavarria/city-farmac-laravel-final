<?php

use App\Http\Controllers\AuthSimuladoController;
use App\Http\Controllers\ProductoPublicoController;
use App\Http\Controllers\PublicoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicoController::class, 'index'])->name('home');

Route::get('/productos', [ProductoPublicoController::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [ProductoPublicoController::class, 'show'])
    ->whereNumber('id')
    ->name('productos.show');
Route::post('/productos/{id}/comentarios', [ProductoPublicoController::class, 'storeComentario'])
    ->whereNumber('id')
    ->name('productos.comentarios.store');

Route::get('/contacto', [PublicoController::class, 'create'])->name('contacto');
Route::post('/contacto', [PublicoController::class, 'store'])->name('contacto.store');

Route::get('/login', [AuthSimuladoController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthSimuladoController::class, 'login'])->name('login.store');
Route::get('/registro', [AuthSimuladoController::class, 'showRegistro'])->name('registro');
Route::post('/registro', [AuthSimuladoController::class, 'registro'])->name('registro.store');