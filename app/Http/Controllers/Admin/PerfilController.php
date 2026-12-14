<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perfil;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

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
        $perfiles = Perfil::withCount('usuarios')->orderBy('nombre')->get();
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
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:perfiles,nombre'],
            'secciones' => ['nullable', 'array'],
            'activo' => ['nullable', 'boolean'],
        ]);

        Perfil::create([
            'nombre' => $datos['nombre'],
            'secciones' => $datos['secciones'] ?? [],
            'activo' => $request->boolean('activo', true),
        ]);

        return redirect()->route('admin.perfiles.index')
            ->with('success', 'Perfil guardado correctamente.');
    }

    public function show(int $id)
    {
        return redirect()->route('admin.perfiles.edit', $id);
    }

    public function edit(int $id)
    {
        $perfil = Perfil::findOrFail($id);
        $seccionesPanel = $this->seccionesPanel;

        return view('admin.perfiles.edit', compact('perfil', 'seccionesPanel'));
    }

    public function update(Request $request, int $id)
    {
        $perfil = Perfil::findOrFail($id);

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('perfiles', 'nombre')->ignore($perfil->id)],
            'secciones' => ['nullable', 'array'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $perfil->update([
            'nombre' => $datos['nombre'],
            'secciones' => $datos['secciones'] ?? [],
            'activo' => $request->boolean('activo', true),
        ]);

        return redirect()->route('admin.perfiles.index')
            ->with('success', "Perfil #{$id} actualizado correctamente.");
    }

    public function cambiarEstado(int $id)
    {
        $usuarioActual = Auth::user();

        if ($id === (int) $usuarioActual?->perfil_id) {
            return back()->withErrors(['perfil' => 'No podés desactivar el perfil que estás usando actualmente.']);
        }

        $perfil = Perfil::findOrFail($id);
        $perfil->activo = !$perfil->activo;
        $perfil->save();

        return back()->with('success', "Estado del perfil #{$id} actualizado.");
    }
}