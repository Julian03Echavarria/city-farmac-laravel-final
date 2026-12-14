<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perfil;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('perfil')->latest('id')->get();
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $usuario = null;
        $perfiles = Perfil::where('activo', true)->orderBy('nombre')->get();

        return view('admin.usuarios.create', compact('usuario', 'perfiles'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:4'],
            'perfil_id' => ['nullable', 'integer', 'exists:perfiles,id'],
            'activo' => ['nullable', 'boolean'],
        ]);

        User::create([
            'name' => $datos['nombre'],
            'email' => $datos['email'],
            'password' => $datos['password'],
            'perfil_id' => $datos['perfil_id'] ?? null,
            'activo' => $request->boolean('activo', true),
        ]);

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    public function show(int $id)
    {
        return redirect()->route('admin.usuarios.edit', $id);
    }

    public function edit(int $id)
    {
        $usuario = User::findOrFail($id);
        $perfiles = Perfil::where('activo', true)->orderBy('nombre')->get();

        return view('admin.usuarios.edit', compact('usuario', 'perfiles'));
    }

    public function update(Request $request, int $id)
    {
        $usuario = User::findOrFail($id);

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($usuario->id)],
            'password' => ['nullable', 'string', 'min:4'],
            'perfil_id' => ['nullable', 'integer', 'exists:perfiles,id'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'name' => $datos['nombre'],
            'email' => $datos['email'],
            'perfil_id' => $datos['perfil_id'] ?? null,
            'activo' => $request->boolean('activo', true),
        ];

        if (!empty($datos['password'])) {
            $payload['password'] = $datos['password'];
        }

        $usuario->update($payload);

        return redirect()->route('admin.usuarios.index')
            ->with('success', "Usuario #{$id} actualizado correctamente.");
    }

    public function cambiarEstado(int $id)
        {
            if ($id === (int) Auth::id()) {
                return back()->withErrors(['usuario' => 'No podés desactivar tu propio usuario mientras tenés sesión iniciada.']);
            }

            $usuario = User::findOrFail($id);
            $usuario->activo = !$usuario->activo;
            $usuario->save();

            return back()->with('success', "Estado del usuario #{$id} actualizado.");
        }
}