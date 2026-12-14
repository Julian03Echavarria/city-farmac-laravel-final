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

Route::post('/logout', [AuthSimuladoController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware('admin.acceso')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->middleware('admin.acceso:dashboard')->name('dashboard');

    Route::middleware('admin.acceso:productos')->group(function () {
        Route::patch('/productos/{producto}/activo', [ProductoController::class, 'cambiarEstado'])->name('productos.estado');
        Route::resource('productos', ProductoController::class)->except(['destroy']);
    });

    Route::middleware('admin.acceso:categorias')->group(function () {
        Route::patch('/categorias/{categoria}/estado', [CategoriaController::class, 'cambiarEstado'])->name('categorias.estado');
        Route::resource('categorias', CategoriaController::class)->except(['destroy']);
    });

    Route::middleware('admin.acceso:marcas')->group(function () {
        Route::patch('/marcas/{marca}/activo', [MarcaController::class, 'cambiarEstado'])->name('marcas.estado');
        Route::resource('marcas', MarcaController::class)->except(['destroy']);
    });

    Route::middleware('admin.acceso:comentarios')->group(function () {
        Route::patch('/comentarios/{comentario}/activo', [ComentarioController::class, 'cambiarEstado'])->name('comentarios.estado');
        Route::resource('comentarios', ComentarioController::class)->except(['destroy']);
    });

    Route::middleware('admin.acceso:usuarios')->group(function () {
        Route::patch('/usuarios/{id}/estado', [UsuarioController::class, 'cambiarEstado'])->name('usuarios.estado');
        Route::resource('usuarios', UsuarioController::class)->except(['destroy']);
    });

    Route::middleware('admin.acceso:perfiles')->group(function () {
        Route::patch('/perfiles/{id}/activo', [PerfilController::class, 'cambiarEstado'])->name('perfiles.estado');
        Route::resource('perfiles', PerfilController::class)->except(['destroy']);
    });
});