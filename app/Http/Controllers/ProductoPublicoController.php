<?php

namespace App\Http\Controllers;

use App\Support\CatalogoData;
use Illuminate\Http\Request;

class ProductoPublicoController extends Controller
{
    public function index(Request $request)
    {
        $categoriaFiltro = $request->query('categoria');
        $subcategoriaFiltro = $request->query('subcategoria');
        $marcaFiltro = $request->query('marca');
        $orden = $request->query('orden', 'destacados');

        $categoriasPrincipales = CatalogoData::categorias()
            ->where('activo', true)
            ->whereNull('padre_id')
            ->values();

        $marcas = CatalogoData::marcas()
            ->where('activo', true)
            ->values();

        $productos = CatalogoData::productos()
            ->where('activo', true)
            ->when($categoriaFiltro && !$subcategoriaFiltro, fn ($col) => $col->where('categoria', $categoriaFiltro))
            ->when($subcategoriaFiltro, fn ($col) => $col->filter(fn ($prod) => in_array($subcategoriaFiltro, 
                                                                        (array) ($prod['subcategoria'] ?? []), true)))
            ->when($marcaFiltro, fn ($col) => $col->where('marca', $marcaFiltro));

        $productos = $productos->map(function ($prod) {
            $aprobados = collect($prod['comentarios'] ?? [])->where('aprobado', true);
            $promedio = $aprobados->count() > 0 ? round($aprobados->avg('puntaje'), 1) : 0;
            $prod['promedio'] = $promedio;
            return $prod;
        });
 
        $productos = match ($orden) {
            'ranqueados' => $productos->sortByDesc(function ($prod) {
                $aprobados = collect($prod['comentarios'] ?? [])->where('aprobado', true);
                return $aprobados->count() > 0 ? $aprobados->avg('puntaje') : 0;
            })->values(),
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
        $producto = CatalogoData::productos()
            ->where('activo', true)
            ->firstWhere('id', $id);

        if (! $producto) {
            abort(404);
        }

        $comentariosAprobados = collect($producto['comentarios'] ?? [])
            ->where('aprobado', true)
            ->values();

        $promedio = $comentariosAprobados->count() > 0
            ? round($comentariosAprobados->avg('puntaje'), 1)
            : 0;

        return view('public.productos.show', compact('producto', 'comentariosAprobados', 'promedio'));
    }

    public function storeComentario(Request $request, int $id)
    {
        $producto = CatalogoData::productos()->firstWhere('id', $id);
        if (! $producto) {
            abort(404);
        }

        $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'comentario' => ['required', 'string', 'max:1000'],
            'puntaje' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        return back()->with('success', 'Comentario enviado para revisión (simulación sin base de datos).');
    }
}