@props(['title' => 'Panel de Control - City Farmacia'])
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/css/styles.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
            <div class="container-fluid px-4">
                <a class="navbar-brand fw-bold text-success" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-shield-lock me-2"></i>City Farmacia - Admin
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPanel" aria-controls="navbarPanel" aria-expanded="false" aria-label="Alternar navegación del panel">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarPanel">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}"><i class="bi bi-house me-1"></i>Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('admin.productos.*')) active @endif" href="{{ route('admin.productos.index') }}"><i class="bi bi-box-seam me-1"></i>Productos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('admin.categorias.*')) active @endif" href="{{ route('admin.categorias.index') }}"><i class="bi bi-tags me-1"></i>Categorías</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('admin.marcas.*')) active @endif" href="{{ route('admin.marcas.index') }}"><i class="bi bi-award me-1"></i>Marcas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('admin.comentarios.*')) active @endif" href="{{ route('admin.comentarios.index') }}"><i class="bi bi-chat-left-text me-1"></i>Comentarios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('admin.usuarios.*')) active @endif" href="{{ route('admin.usuarios.index') }}"><i class="bi bi-people me-1"></i>Usuarios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('admin.perfiles.*')) active @endif" href="{{ route('admin.perfiles.index') }}"><i class="bi bi-shield-check me-1"></i>Perfiles</a>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm" target="_blank" rel="noopener">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Ver Sitio Público
                        </a>
                        <span class="text-light small"><i class="bi bi-person-circle me-1"></i>Admin</span>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-shrink-0 my-4">
        <div class="container-fluid px-4">
            <x-alert />
            {{ $slot }}
        </div>
    </main>

    <footer class="footer mt-auto py-3 bg-dark text-white text-center">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} City Farmac - Panel de Administración</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>