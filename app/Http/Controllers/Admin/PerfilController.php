<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatalogoData;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    private array $seccionesPanel = [
        'dashboard' => 'Inicio / Dashboard',
        'productos' => 'Productos',
        'categorias' => 'Categorías',
        'marcas' => 'Marcas',
        'comentarios' => 'Comentarios',
        'usuarios' => 'Usuarios',
        'perfiles' => 'Perfiles',
    ];

    public function index()
    {
        $perfiles = CatalogoData::perfiles()->values();
        return view('admin.perfiles.index', compact('perfiles'));
    }

    public function create()
    {
        $perfil = null;
        $seccionesPanel = $this->seccionesPanel;

        return view('admin.perfiles.create', compact('perfil', 'seccionesPanel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'secciones' => ['nullable', 'array'],
        ]);

        return redirect()->route('admin.perfiles.index')
            ->with('success', 'Perfil guardado correctamente (simulación sin base de datos).');
    }

    public function show(int $id)
    {
        return redirect()->route('admin.perfiles.edit', $id);
    }

    public function edit(int $id)
    {
        $perfil = CatalogoData::perfiles()->firstWhere('id', $id);
        if (! $perfil) {
            abort(404);
        }

        $seccionesPanel = $this->seccionesPanel;

        return view('admin.perfiles.edit', compact('perfil', 'seccionesPanel'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'secciones' => ['nullable', 'array'],
        ]);

        return redirect()->route('admin.perfiles.index')
            ->with('success', "Perfil #{$id} actualizado correctamente (simulación sin base de datos).");
    }

    public function destroy(int $id)
    {
        return back()->with('success', "Estado del perfil #{$id} actualizado (simulación sin base de datos).");
    }
}