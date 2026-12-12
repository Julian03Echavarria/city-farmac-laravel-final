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

use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ComentarioController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarcaController;
use App\Http\Controllers\Admin\PerfilController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\UsuarioController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/productos/{producto}/activo', [ProductoController::class, 'cambiarEstado'])->name('productos.estado');
    Route::patch('/categorias/{categoria}/activo', [CategoriaController::class, 'cambiarEstado'])->name('categorias.estado');
    Route::patch('/marcas/{marca}/activo', [MarcaController::class, 'cambiarEstado'])->name('marcas.estado');
    Route::patch('/comentarios/{comentario}/activo', [ComentarioController::class, 'cambiarEstado'])->name('comentarios.estado');
    Route::patch('/usuarios/{id}/estado', [UsuarioController::class, 'cambiarEstado'])->name('usuarios.estado');
    Route::patch('/perfiles/{id}/activo', [PerfilController::class, 'cambiarEstado'])->name('perfiles.estado');


    Route::resource('productos', ProductoController::class)->except(['destroy']);
    Route::resource('categorias', CategoriaController::class)->except(['destroy']);
    Route::resource('marcas', MarcaController::class)->except(['destroy']);
    Route::resource('comentarios', ComentarioController::class)->except(['destroy']);
    Route::resource('usuarios', UsuarioController::class)->except(['destroy']);
    Route::resource('perfiles', PerfilController::class)->except(['destroy']);
});