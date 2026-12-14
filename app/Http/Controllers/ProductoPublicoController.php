<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Comentario;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoPublicoController extends Controller
{
    public function index(Request $request)
    {
        $categoriaFiltro = $request->query('categoria');
        $subcategoriaFiltro = $request->query('subcategoria');
        $marcaFiltro = $request->query('marca');
        $orden = $request->query('orden', 'destacados');

        $categoriasPrincipales = Categoria::with('subcategorias')
            ->where('activo', true)
            ->whereNull('categoria_padre_id')
            ->orderBy('nombre')
            ->get();

        $marcas = Marca::where('activo', true)
            ->orderBy('nombre')
            ->get();

        $productos = Producto::with(['categoria', 'marca', 'comentarios'])
            ->where('activo', true)
            ->when($categoriaFiltro && !$subcategoriaFiltro, function ($query) use ($categoriaFiltro) {
                $idsCategorias = Categoria::where('id', $categoriaFiltro)
                    ->orWhere('categoria_padre_id', $categoriaFiltro)
                    ->pluck('id');
                $query->whereIn('categoria_id', $idsCategorias);
            })
            ->when($subcategoriaFiltro, fn ($query) => $query->where('categoria_id', $subcategoriaFiltro))
            ->when($marcaFiltro, fn ($query) => $query->where('marca_id', $marcaFiltro))
            ->get();

        $productos = $productos->map(function ($prod) {
            $aprobados = $prod->comentarios->where('aprobado', true);
            $prod->promedio = $aprobados->count() > 0 ? round($aprobados->avg('puntaje'), 1) : 0;
            return $prod;
        });

        $productos = match ($orden) {
            'ranqueados' => $productos->sortByDesc('promedio')->values(),
            'az' => $productos->sortBy('nombre', SORT_NATURAL | SORT_FLAG_CASE)->values(),
            'za' => $productos->sortByDesc('nombre', SORT_NATURAL | SORT_FLAG_CASE)->values(),
            default => $productos->sortByDesc('destacado')->values(),
        };

        return view('public.productos.index', compact(
            'productos',
            'categoriasPrincipales',
            'marcas',
            'categoriaFiltro',
            'subcategoriaFiltro',
            'marcaFiltro',
            'orden'
        ));
    }

    public function show(int $id)
    {
        $producto = Producto::with(['categoria', 'marca', 'comentarios'])
            ->where('activo', true)
            ->findOrFail($id);

        $comentariosAprobados = $producto->comentarios
            ->where('aprobado', true)
            ->sortByDesc('id')
            ->values();

        $promedio = $comentariosAprobados->count() > 0
            ? round($comentariosAprobados->avg('puntaje'), 1)
            : 0;

        return view('public.productos.show', compact('producto', 'comentariosAprobados', 'promedio'));
    }

    public function storeComentario(Request $request, int $id)
    {
        $producto = Producto::where('activo', true)->findOrFail($id);

        $datos = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'comentario' => ['required', 'string', 'max:1000'],
            'puntaje' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        Comentario::create([
            'producto_id' => $producto->id,
            'email' => $datos['email'],
            'comentario' => $datos['comentario'],
            'puntaje' => $datos['puntaje'],
            'aprobado' => false,
        ]);

        return back()->with('success', 'Comentario enviado correctamente. Quedará visible una vez aprobado.');
    }
}