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
            <form action="{{ route('admin.productos.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="categoria" class="form-label fw-semibold">Categoría</label>
                    <select name="categoria" id="categoria" class="form-select">
                        <option value="">Todas las categorías</option>
                        @foreach ($categorias as $cat)
                            <option value="{{ $cat->id }}" @selected((string) $categoriaFiltro === (string) $cat->id)>
                                {{ $cat->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="subcategoria" class="form-label fw-semibold">Subcategoría</label>
                    <select name="subcategoria" id="subcategoria" class="form-select">
                        <option value="">Todas las subcategorías</option>
                        @foreach ($subcategorias as $sub)
                            <option value="{{ $sub->id }}" @selected((string) $subcategoriaFiltro === (string) $sub->id)>
                                {{ $sub->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>Filtrar
                    </button>
                    <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-secondary">
                        Limpiar
                    </a>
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
                            <th scope="col">Categoría</th>
                            <th scope="col">Marca</th>
                            <th scope="col">Modelo</th>
                            <th scope="col">Precio</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="text-end pe-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($productos as $prod)
                            <tr>
                                <td class="ps-3 fw-bold">#{{ $prod->id }}</td>
                                <td>
                                    @if ($prod->imagen)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($prod->imagen) }}"
                                             alt="{{ $prod->nombre }}"
                                             class="rounded border object-fit-cover"
                                             style="width: 44px; height: 44px;">
                                    @else
                                        <span class="badge bg-light text-muted border">Sin img</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $prod->nombre }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $prod->categoria?->nombre ?? '—' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $prod->marca?->nombre ?? '—' }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $prod->modelo }}</td>
                                <td class="fw-bold text-success">
                                    ${{ number_format((float) $prod->precio, 2, ',', '.') }}
                                </td>
                                <td>
                                    @if ($prod->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.comentarios.index', ['producto_id' => $prod->id]) }}"
                                           class="btn btn-outline-secondary"
                                           title="Ver comentarios">
                                            <i class="bi bi-chat-dots"></i>
                                        </a>
                                        <a href="{{ route('admin.productos.edit', $prod->id) }}"
                                           class="btn btn-outline-primary"
                                           title="Modificar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.productos.estado', $prod->id) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="btn btn-outline-warning btn-sm"
                                                    title="Activar / Inactivar">
                                                <i class="bi {{ $prod->activo ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    No hay productos para mostrar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>