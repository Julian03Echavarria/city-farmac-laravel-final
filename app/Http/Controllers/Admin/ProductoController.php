<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $categoriaFiltro = $request->query('categoria');
        $subcategoriaFiltro = $request->query('subcategoria');

        $categorias = Categoria::whereNull('categoria_padre_id')->orderBy('nombre')->get();
        $subcategorias = Categoria::whereNotNull('categoria_padre_id')->orderBy('nombre')->get();

        $productos = Producto::with(['categoria', 'marca'])
            ->when($categoriaFiltro, fn ($q) => $q->where('categoria_id', $categoriaFiltro))
            ->when($subcategoriaFiltro, fn ($q) => $q->where('categoria_id', $subcategoriaFiltro))
            ->latest('id')
            ->get();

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
        $categorias = Categoria::orderBy('nombre')->get();
        $marcas = Marca::where('activo', true)->orderBy('nombre')->get();
        $producto = null;

        return view('admin.productos.create', compact('producto', 'categorias', 'marcas'));
    }

    public function store(Request $request)
    {
        if ($request->has('precio')) {
            $request->merge(['precio' => str_replace(',', '.', $request->input('precio'))]);
        }

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string', 'max:1500'],
            'precio' => ['required', 'numeric', 'min:0'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'marca_id' => ['required', 'integer', 'exists:marcas,id'],
            'modelo' => ['required', 'string', 'max:100'],
            'imagen' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'destacado' => ['nullable', 'boolean'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
            $nombreArchivo = Str::random(40) . '.' . $archivo->getClientOriginalExtension();
            $archivo->move(public_path('img/productos'), $nombreArchivo);
            $rutaImagen = 'img/productos/' . $nombreArchivo;
        }

        Producto::create([
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'],
            'precio' => $datos['precio'],
            'categoria_id' => $datos['categoria_id'],
            'marca_id' => $datos['marca_id'],
            'modelo' => $datos['modelo'],
            'imagen' => $rutaImagen,
            'destacado' => $request->boolean('destacado', false),
            'activo' => $request->boolean('activo', true),
        ]);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function show(int $id)
    {
        $producto = Producto::with(['categoria', 'marca'])->findOrFail($id);

        return view('admin.productos.show', compact('producto'));
    }

    public function edit(int $id)
    {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::orderBy('nombre')->get();
        $marcas = Marca::where('activo', true)->orderBy('nombre')->get();

        return view('admin.productos.edit', compact('producto', 'categorias', 'marcas'));
    }

    public function update(Request $request, int $id)
    {
        $producto = Producto::findOrFail($id);

        if ($request->has('precio')) {
            $request->merge(['precio' => str_replace(',', '.', $request->input('precio'))]);
        }

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string', 'max:1500'],
            'precio' => ['required', 'numeric', 'min:0'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'marca_id' => ['required', 'integer', 'exists:marcas,id'],
            'modelo' => ['required', 'string', 'max:100'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'destacado' => ['nullable', 'boolean'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $rutaImagen = $producto->imagen;

        if ($request->hasFile('imagen')) {
            if ($producto->imagen && !Str::startsWith($producto->imagen, ['http://', 'https://'])) {
                $limpia = ltrim($producto->imagen, '/');
                $candidata = Str::startsWith($limpia, 'img/')
                    ? public_path($limpia)
                    : (Str::startsWith($limpia, 'storage/')
                        ? public_path($limpia)
                        : public_path('img/' . $limpia));

                if (is_file($candidata)) {
                    @unlink($candidata);
                }
            }

            $archivo = $request->file('imagen');
            $nombreArchivo = Str::random(40) . '.' . $archivo->getClientOriginalExtension();
            $archivo->move(public_path('img/productos'), $nombreArchivo);
            $rutaImagen = 'img/productos/' . $nombreArchivo;
        }

        $producto->update([
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'],
            'precio' => $datos['precio'],
            'categoria_id' => $datos['categoria_id'],
            'marca_id' => $datos['marca_id'],
            'modelo' => $datos['modelo'],
            'imagen' => $rutaImagen,
            'destacado' => $request->boolean('destacado', false),
            'activo' => $request->boolean('activo', true),
        ]);

        return redirect()->route('admin.productos.index')
            ->with('success', "Producto #{$producto->id} actualizado correctamente.");
    }

    public function cambiarEstado(Producto $producto)
    {
        $producto->activo = !$producto->activo;
        $producto->save();

        return back()->with('success', "Estado de producto #{$producto->id} actualizado correctamente.");
    }
}