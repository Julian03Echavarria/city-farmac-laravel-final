<x-layouts.admin title="Gestión de Productos - City Farmacia">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800"><i class="bi bi-box-seam me-2"></i>Gestión de Productos</h1>
            <p class="text-muted mb-0">Administrá el catálogo de productos de la farmacia.</p>
        </div>
        <a href="{{ route('admin.productos.create') }}" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle me-1"></i>Nuevo Producto
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.productos.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="filtro-cat-admin" class="form-label small fw-semibold">Categoría</label>
                    <select id="filtro-cat-admin" name="categoria" class="form-select form-select-sm">
                        <option value="">Todas las categorías</option>
                        @foreach ($categorias as $cat)
                            <option value="{{ $cat['nombre'] }}" @selected($categoriaFiltro === $cat['nombre'])>{{ $cat['nombre'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filtro-subcat-admin" class="form-label small fw-semibold">Subcategoría</label>
                    <select id="filtro-subcat-admin" name="subcategoria" class="form-select form-select-sm">
                        <option value="">Todas las subcategorías</option>
                        @foreach ($subcategorias as $sub)
                            <option value="{{ $sub }}" @selected($subcategoriaFiltro === $sub)>{{ $sub }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
                    <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-3">ID</th>
                            <th scope="col">Imagen</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Marca</th>
                            <th scope="col">Modelo</th>
                            <th scope="col">Precio</th>
                            <th scope="col" class="text-end pe-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($productos as $prod)
                            <tr>
                                <td class="ps-3 fw-bold">#{{ $prod['id'] }}</td>
                                <td>
                                    <img src="{{ asset('storage/' . $prod->imagen) }}" alt="{{ $prod->nombre }}" class="rounded" style="width: 48px; height: 48px; object-fit: contain;">
                                </td>
                                <td class="fw-semibold">{{ $prod['nombre'] }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $prod->marca?->nombre ?? 'Sin marca' }}</span></td>
                                <td><small class="text-muted">{{ $prod['modelo'] ?? 'N/A' }}</small></td>
                                <td class="fw-bold text-success">${{ number_format((float) $prod['precio'], 2, ',', '.') }}</td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.productos.show', $prod['id']) }}" class="btn btn-outline-secondary" title="Ver comentarios">
                                            <i class="bi bi-chat-dots"></i>
                                        </a>
                                        <a href="{{ route('admin.productos.edit', $prod['id']) }}" class="btn btn-outline-primary" title="Modificar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.productos.estado', $prod['id']) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-warning btn-sm" title="Activar / Inactivar">
                                                <i class="bi bi-toggle-on"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No hay productos para mostrar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>