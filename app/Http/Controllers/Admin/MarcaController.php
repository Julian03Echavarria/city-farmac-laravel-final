<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatalogoData;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = CatalogoData::marcas()->values();
        return view('admin.marcas.index', compact('marcas'));
    }

    public function create()
    {
        $marca = null;
        return view('admin.marcas.create', compact('marca'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
        ]);

        return redirect()->route('admin.marcas.index')
            ->with('success', 'Marca registrada correctamente (simulación sin base de datos).');
    }

    public function show(int $id)
    {
        return redirect()->route('admin.marcas.edit', $id);
    }

    public function edit(int $id)
    {
        $marca = CatalogoData::marcas()->firstWhere('id', $id);
        if (! $marca) {
            abort(404);
        }

        return view('admin.marcas.edit', compact('marca'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
        ]);

        return redirect()->route('admin.marcas.index')
            ->with('success', "Marca #{$id} actualizada correctamente (simulación sin base de datos).");
    }

    public function destroy(int $id)
    {
        return back()->with('success', "Estado de marca #{$id} actualizado (simulación sin base de datos).");
    }
}