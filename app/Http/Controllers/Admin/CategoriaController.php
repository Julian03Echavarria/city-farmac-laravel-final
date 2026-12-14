<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categoria;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $padreId = $request->query('padre_id');
        
        $padres = Categoria::whereNull('categoria_padre_id')->orderBy('nombre')->withCount('productos')->get();
    
        $categorias = ($padreId !== null && $padreId !== '')
            ? Categoria::where('categoria_padre_id', (int) $padreId)->orderBy('nombre')->withCount('productos')->get()
            : $padres;

        $categoriaPadre = ($padreId !== null && $padreId !== '') ? Categoria::find((int) $padreId) : null;

        return view('admin.categorias.index', compact('categorias', 'padres', 'padreId', 'categoriaPadre'));
    }

    public function create()
    {
        $padres = Categoria::whereNull('categoria_padre_id')->orderBy('nombre')->get();
        $categoria = null;

        return view('admin.categorias.create', compact('categoria', 'padres'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120', 'unique:categorias,nombre'],
            'categoria_padre_id' => ['nullable', 'integer', 'exists:categorias,id'],
            'activo' => ['nullable', 'boolean'],
        ]);

        Categoria::create([
            'nombre' => $datos['nombre'],
            'categoria_padre_id' => $datos['categoria_padre_id'] ?? null,
            'activo' => $request->boolean('activo'),
        ]);

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría guardada correctamente.');
    }

    public function show(int $id)
    {
        return redirect()->route('admin.categorias.index', ['padre_id' => $id]);
    }

    public function edit(int $id)
    {
        $categoria = Categoria::findOrFail($id);

        $padres = Categoria::whereNull('categoria_padre_id')->where('id', '!=', $categoria->id)->orderBy('nombre')->get();

        return view('admin.categorias.edit', compact('categoria', 'padres'));
    }

    public function update(Request $request, int $id)
    {
        $categoria = Categoria::findOrFail($id);

        $datos =$request->validate([
            'nombre' => ['required', 'string', 'max:120', Rule::unique('categorias', 'nombre')->ignore($categoria->id) ],
            'categoria_padre_id' => ['nullable', 'integer', 'exists:categorias,id', Rule::notIn([$categoria->id])],
            'activo' => ['nullable', 'boolean'],
        ]);

        $categoria->update([
            'nombre' => $datos['nombre'],
            'categoria_padre_id' => $datos['categoria_padre_id'] ?? null,
            'activo' => $request->boolean('activo'),
        ]);

        return redirect()->route('admin.categorias.index')
            ->with('success', "Categoría #{$id} actualizada correctamente.");
    }

    public function cambiarEstado(Categoria $categoria){
    
        $categoria->activo = !$categoria->activo;
        $categoria->save();

        return back()->with('success', "Estado de categoría #{$categoria->id} actualizado correctamente.");

    }

}