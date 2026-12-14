<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthSimuladoController extends Controller
{
    public function showLogin()
    {
        return view('public.login');
    }

    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['email' => $credenciales['email'], 'password' => $credenciales['password'], 'activo' => true])) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->perfil_id) {
                return redirect()->route('admin.dashboard')
                    ->with('success', "Bienvenido/a, {$user->name}.");
            }

            return redirect()->route('home')
                ->with('success', "Sesión iniciada como {$user->name}.");
        }

        return back()->withErrors([
            'email' => 'Credenciales inválidas o usuario inactivo.',
        ])->onlyInput('email');
    }

    public function showRegistro()
    {
        return view('public.registro');
    }

    public function registro(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
        ]);

        // Si todavía no hay usuarios en la base, el primero queda con perfil Administrador
        $perfilAdminId = null;
        if (User::count() === 0) {
            $perfilAdmin = Perfil::firstOrCreate(
                ['nombre' => 'Administrador'],
                [
                    'secciones' => ['dashboard', 'productos', 'categorias', 'marcas', 'comentarios', 'usuarios', 'perfiles'],
                    'activo' => true,
                ]
            );
            $perfilAdminId = $perfilAdmin->id;
        }

        User::create([
            'name' => $datos['nombre'],
            'email' => $datos['email'],
            'password' => $datos['password'],
            'perfil_id' => $perfilAdminId,
            'activo' => true,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registro completado. Ya podés iniciar sesión.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Sesión cerrada.');
    }
}