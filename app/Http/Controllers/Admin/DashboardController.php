<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatalogoData;

class DashboardController extends Controller
{
    public function index()
    {
        $conteos = [
            'productos' => CatalogoData::productos()->count(),
            'categorias' => CatalogoData::categorias()->whereNull('padre_id')->count(),
            'marcas' => CatalogoData::marcas()->count(),
            'comentarios' => CatalogoData::comentarios()->count(),
            'usuarios' => CatalogoData::usuarios()->count(),
            'perfiles' => CatalogoData::perfiles()->count(),
        ];

        return view('admin.dashboard', compact('conteos'));
    }
}