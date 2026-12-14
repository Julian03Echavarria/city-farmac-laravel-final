<x-layouts.admin title="Gestión de Categorías - City Farmacia">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="bi bi-tags me-2"></i>
                @if ($categoriaPadre)
                    Subcategorías de {{ $categoriaPadre['nombre'] }}
                @else
                    Gestión de Categorías
                @endif
            </h1>
            <p class="text-muted mb-0">Administrá las categorías principales y subcategorías.</p>
        </div>
        <div class="d-flex gap-2">
            @if ($categoriaPadre)
                <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline-secondary">Ver categorías principales</a>
            @endif
            <a href="{{ route('admin.categorias.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle me-1"></i>Nueva Categoría
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-3">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Cant. Productos</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="text-end pe-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categorias as $cat)
                            <tr>
                                <td class="ps-3 fw-bold">#{{ $cat['id'] }}</td>
                                <td class="fw-semibold">{{ $cat['nombre'] }}</td>
                                <td class="text-muted"><small>{{ $cat['descripcion'] ?? '' }}</small></td>
                                <td><span class="badge bg-info text-dark">{{ $cat['productos_count'] ?? 0 }} productos</span></td>
                                <td>
                                    @if ($cat->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        @if (is_null($cat->categoria_padre_id))
                                            <a href="{{ route('admin.categorias.index', ['padre_id' => $cat->id]) }}" class="btn btn-outline-info" title="Ver subcategorías">
                                                <i class="bi bi-diagram-3"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.categorias.edit', $cat->id) }}" class="btn btn-outline-primary" title="Modificar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.categorias.estado', $cat->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-warning btn-sm" title="Activar / Inactivar">
                                                <i class="bi {{ $cat->activo ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No hay categorías para mostrar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>