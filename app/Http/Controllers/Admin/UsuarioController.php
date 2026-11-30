<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatalogoData;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = CatalogoData::usuarios()->values();
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $usuario = null;
        $perfiles = CatalogoData::perfiles()->values();

        return view('admin.usuarios.create', compact('usuario', 'perfiles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:4'],
            'perfil' => ['required', 'string', 'max:80'],
        ]);

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario creado correctamente (simulación sin base de datos).');
    }

    public function show(int $id)
    {
        return redirect()->route('admin.usuarios.edit', $id);
    }

    public function edit(int $id)
    {
        $usuario = CatalogoData::usuarios()->firstWhere('id', $id);
        if (! $usuario) {
            abort(404);
        }

        $perfiles = CatalogoData::perfiles()->values();

        return view('admin.usuarios.edit', compact('usuario', 'perfiles'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['nullable', 'string', 'min:4'],
            'perfil' => ['required', 'string', 'max:80'],
        ]);

        return redirect()->route('admin.usuarios.index')
            ->with('success', "Usuario #{$id} actualizado correctamente (simulación sin base de datos).");
    }

    public function destroy(int $id)
    {
        return back()->with('success', "Estado del usuario #{$id} cambiado (simulación sin base de datos).");
    }
}