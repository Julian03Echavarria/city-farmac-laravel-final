@props(['title' => 'City Farmac - Farmacia y Perfumería'])
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/css/styles.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                    <i class="bi bi-capsule me-2"></i>City Farmac
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPublica" aria-controls="navPublica" aria-expanded="false" aria-label="Alternar navegación">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navPublica">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('productos.*')) active @endif" href="{{ route('productos.index') }}">Catálogo</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('contacto')) active @endif" href="{{ route('contacto') }}">Contáctenos</a>
                        </li>
                    </ul>
                    <div class="d-flex gap-2">
                        <a href="{{ route('registro') }}" class="btn btn-outline-light btn-sm">Registrarse</a>
                        <a href="{{ route('login') }}" class="btn btn-light btn-sm text-success fw-semibold">
                            <i class="bi bi-person-fill me-1"></i>Acceso Admin
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-shrink-0 my-4">
        <div class="container">
            <x-alert />
            {{ $slot }}
        </div>
    </main>

    <footer class="footer mt-auto py-3 bg-dark text-white text-center">
        <div class="container">
            <p class="mb-1">&copy; {{ date('Y') }} City Farmac. Todos los derechos reservados.</p>
            <small class="text-secondary">Cadena de farmacias y perfumerías</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>