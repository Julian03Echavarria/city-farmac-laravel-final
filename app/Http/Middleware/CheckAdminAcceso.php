<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminAcceso
{
    public function handle(Request $request, Closure $next, ?string $seccion = null): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Debés iniciar sesión para acceder al panel.',
            ]);
        }

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Debés iniciar sesión para acceder al panel.',
            ]);
        }

        $user->loadMissing('perfil');

        if (!$user->activo || !$user->perfil || !$user->perfil->activo) {
            return redirect()->route('home')->withErrors([
                'acceso' => 'Tu cuenta no tiene permisos de administración activos.',
            ]);
        }

        $secciones = is_array($user->perfil->secciones) ? $user->perfil->secciones : [];

        if ($seccion && !in_array($seccion, $secciones, true)) {
            abort(403, 'No tenés permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}