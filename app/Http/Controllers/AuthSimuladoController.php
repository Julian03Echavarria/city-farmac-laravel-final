<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthSimuladoController extends Controller
{
    public function showLogin()
    {
        return view('public.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Acceso simulado exitoso al panel de administración.');
    }

    public function showRegistro()
    {
        return view('public.registro');
    }

    public function registro(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
        ]);

        return redirect()->route('login')
            ->with('success', 'Registro simulado completado. Ya podés ingresar.');
    }
}