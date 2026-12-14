<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function index(Request $request)
    {
        $estadoFiltro = $request->query('estado', 'todos');

        $comentarios = Comentario::with('producto')
            ->when($estadoFiltro === 'aprobados', fn ($q) => $q->where('aprobado', true))
            ->when($estadoFiltro === 'rechazados', fn ($q) => $q->where('aprobado', false))
            ->latest('id')
            ->get();

        return view('admin.comentarios.index', compact('comentarios', 'estadoFiltro'));
    }

    public function create()
    {
        return redirect()->route('admin.comentarios.index');
    }

    public function store(Request $request)
    {
        return back()->with('success', 'Acción de comentario procesada.');
    }

    public function show(int $id)
    {
        return redirect()->route('admin.comentarios.index');
    }

    public function edit(int $id)
    {
        $comentario = Comentario::findOrFail($id);
        $comentario->aprobado = ! $comentario->aprobado;
        $comentario->save();

        return back()->with('success', "Estado de aprobación del comentario #{$comentario->id} actualizado.");
    }

    public function update(Request $request, int $id)
    {
        $comentario = Comentario::findOrFail($id);

        if ($request->has('aprobado')) {
            $comentario->aprobado = $request->boolean('aprobado');
        } else {
            $comentario->aprobado = ! $comentario->aprobado;
        }

        $comentario->save();

        return back()->with('success', "Estado del comentario #{$comentario->id} actualizado.");
    }

    public function destroy(int $id)
    {
        $comentario = Comentario::findOrFail($id);
        $comentario->delete();

        return back()->with('success', "Comentario #{$id} eliminado correctamente.");
    }
}