<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatalogoData;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $padreId = $request->query('padre_id');
        $todas = CatalogoData::categorias();
        $padres = $todas->whereNull('padre_id')->values();

        $categorias = $padreId !== null && $padreId !== ''
            ? $todas->where('padre_id', (int) $padreId)->values()
            : $padres;

        $categoriaPadre = $padreId ? $todas->firstWhere('id', (int) $padreId) : null;

        return view('admin.categorias.index', compact('categorias', 'padres', 'padreId', 'categoriaPadre'));
    }

    public function create()
    {
        $padres = CatalogoData::categorias()->whereNull('padre_id')->values();
        $categoria = null;

        return view('admin.categorias.create', compact('categoria', 'padres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'padre_id' => ['nullable', 'integer'],
        ]);

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría guardada correctamente (simulación sin base de datos).');
    }

    public function show(int $id)
    {
        return redirect()->route('admin.categorias.index', ['padre_id' => $id]);
    }

    public function edit(int $id)
    {
        $categoria = CatalogoData::categorias()->firstWhere('id', $id);
        if (! $categoria) {
            abort(404);
        }

        $padres = CatalogoData::categorias()->whereNull('padre_id')->values();

        return view('admin.categorias.edit', compact('categoria', 'padres'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'padre_id' => ['nullable', 'integer'],
        ]);

        return redirect()->route('admin.categorias.index')
            ->with('success', "Categoría #{$id} actualizada correctamente (simulación sin base de datos).");
    }

    public function destroy(int $id)
    {
        return back()->with('success', "Estado de categoría #{$id} actualizado (simulación sin base de datos).");
    }
}