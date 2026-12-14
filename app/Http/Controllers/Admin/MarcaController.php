<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatalogoData;
use Illuminate\Http\Request;
use App\Models\Marca;
use Illuminate\Validation\Rule;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::orderBy('nombre')->get();
        return view('admin.marcas.index', compact('marcas'));
    }

    public function create()
    {
        $marca = null;
        return view('admin.marcas.create', compact('marca'));
    }

    public function store(Request $request)
    {
       $datos = $request->validate([
        'nombre' => ['required', 'string', 'max:120', 'unique:marcas,nombre'],
        'activo' => ['nullable', 'boolean'],
        ]);

        Marca::create([
            'nombre' => $datos['nombre'],
            'activo' => $request->boolean('activo'),
        ]);

        return redirect()->route('admin.marcas.index')
            ->with('success', 'Marca registrada correctamente.');
    }

    public function show(int $id)
    {
        return redirect()->route('admin.marcas.edit', $id);
    }

    public function edit(int $id)
    {
        $marca = Marca::findOrFail($id);

        return view('admin.marcas.edit', compact('marca'));
    }

    public function update(Request $request, int $id)
    {

        $marca = Marca::findOrFail($id);

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120', Rule::unique('marcas', 'nombre')->ignore($marca->id)],
            'activo' => ['nullable', 'boolean'],
        ]);

        $marca->update([
            'nombre' => $datos['nombre'],
            'activo' => $request->boolean('activo'),
        ]);

        return redirect()->route('admin.marcas.index')
            ->with('success', "Marca #{$marca->id} actualizada correctamente.");
    }

    public function cambiarEstado(Marca $marca){
    
        $marca->activo = !$marca->activo;
        $marca->save();

        return back()->with('success', "Estado de marca #{$marca->id} actualizado correctamente.");

    }
}