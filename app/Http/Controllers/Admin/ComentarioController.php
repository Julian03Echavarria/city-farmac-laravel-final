<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatalogoData;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function index(Request $request)
    {
        $estadoFiltro = $request->query('estado', 'todos');

        $comentarios = CatalogoData::comentarios()
            ->when($estadoFiltro === 'activos', fn ($col) => $col->where('activo', true))
            ->when($estadoFiltro === 'inactivos', fn ($col) => $col->where('activo', false))
            ->values();

        return view('admin.comentarios.index', compact('comentarios', 'estadoFiltro'));
    }

    public function create()
    {
        return redirect()->route('admin.comentarios.index');
    }

    public function store(Request $request)
    {
        return back()->with('success', 'Acción de comentario procesada (simulación sin base de datos).');
    }

    public function show(int $id)
    {
        return redirect()->route('admin.comentarios.index');
    }

    public function edit(int $id)
    {
        return back()->with('success', "Estado de aprobación del comentario #{$id} alternado (simulación sin base de datos).");
    }

    public function update(Request $request, int $id)
    {
        return back()->with('success', "Estado del comentario #{$id} actualizado (simulación sin base de datos).");
    }

    public function destroy(int $id)
    {
        return back()->with('success', "Comentario #{$id} desaprobado/eliminado (simulación sin base de datos).");
    }
}