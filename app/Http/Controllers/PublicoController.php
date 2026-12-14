<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class PublicoController extends Controller
{
    public function index()
    {
        $destacados = Producto::with(['categoria', 'marca'])
            ->where('activo', true)
            ->where('destacado', true)
            ->latest('id')
            ->take(6)
            ->get();

        return view('public.home', compact('destacados'));
    }

    public function create()
    {
        return view('public.contacto');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_apellido' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:40'],
            'area' => ['required', 'string', 'max:80'],
            'comentario' => ['required', 'string', 'max:1500'],
        ]);

        return back()->with('success', 'Consulta enviada correctamente.');
    }
}