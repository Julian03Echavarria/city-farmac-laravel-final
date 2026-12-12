<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatalogoData;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $categoriaFiltro = $request->query('categoria');
        $subcategoriaFiltro = $request->query('subcategoria');

        $categorias = CatalogoData::categorias()->whereNull('padre_id')->values();
        $subcategorias = CatalogoData::categorias()
            ->whereNull('padre_id')
            ->pluck('subcategorias')
            ->flatten()
            ->filter()
            ->unique()
            ->values();

        $productos = CatalogoData::productos()
            ->when($categoriaFiltro, fn ($col) => $col->where('categoria', $categoriaFiltro))
            ->when($subcategoriaFiltro, fn ($col) => $col->where('subcategoria', $subcategoriaFiltro))
            ->values();

        return view('admin.productos.index', compact(
            'productos',
            'categorias',
            'subcategorias',
            'categoriaFiltro',
            'subcategoriaFiltro'
        ));
    }

    public function create()
    {
        $categorias = CatalogoData::categorias()->whereNull('padre_id')->values();
        $marcas = CatalogoData::marcas()->values();
        $producto = null;

        return view('admin.productos.create', compact('producto', 'categorias', 'marcas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string', 'max:1500'],
            'precio' => ['required', 'numeric', 'min:0'],
            'categoria' => ['required', 'string', 'max:100'],
            'marca' => ['required', 'string', 'max:100'],
            'modelo' => ['required', 'string', 'max:100'],
            'imagen' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
        }

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto creado correctamente (simulación sin base de datos).');
    }

    public function show(int $id)
    {
        $producto = CatalogoData::productos()->firstWhere('id', $id);
        if (! $producto) {
            abort(404);
        }

        return view('admin.productos.show', compact('producto'));
    }

    public function edit(int $id)
    {
        $producto = CatalogoData::productos()->firstWhere('id', $id);
        if (! $producto) {
            abort(404);
        }

        $categorias = CatalogoData::categorias()->whereNull('padre_id')->values();
        $marcas = CatalogoData::marcas()->values();

        return view('admin.productos.edit', compact('producto', 'categorias', 'marcas'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string', 'max:1500'],
            'precio' => ['required', 'numeric', 'min:0'],
            'categoria' => ['required', 'string', 'max:100'],
            'marca' => ['required', 'string', 'max:100'],
            'modelo' => ['required', 'string', 'max:100'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
        }

        return redirect()->route('admin.productos.index')
            ->with('success', "Producto #{$id} actualizado correctamente (simulación sin base de datos).");
    }

    public function destroy(int $id)
    {
        return back()->with('success', "Estado/eliminación del producto #{$id} simulada correctamente.");
    }

    //public function cambiarEstado(Producto $producto){
        
        
    //}
}