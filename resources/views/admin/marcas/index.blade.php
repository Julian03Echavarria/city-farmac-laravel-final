<x-layouts.admin title="Gestión de Marcas - City Farmacia">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800"><i class="bi bi-award me-2"></i>Gestión de Marcas</h1>
            <p class="text-muted mb-0">Administrá las marcas comerciales del sistema.</p>
        </div>
        <a href="{{ route('admin.marcas.create') }}" class="btn btn-warning text-dark shadow-sm">
            <i class="bi bi-plus-circle me-1"></i>Nueva Marca
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-3">ID</th>
                            <th scope="col">Marca</th>
                            <th scope="col">Origen</th>
                            <th scope="col">Cant. Productos</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="text-end pe-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($marcas as $marca)
                            <tr>
                                <td class="ps-3 fw-bold">#{{ $marca->id }}</td>
                                <td class="fw-semibold">{{ $marca->nombre }}</td>
                                <td class="text-muted">{{ $marca->origen ?? 'N/A' }}</td>
                                <td><span class="badge bg-secondary">{{ $marca->productos_count ?? 0 }} asociados</span></td>
                                <td>
                                    @if ($marca->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.marcas.edit', $marca->id) }}"
                                        class="btn btn-outline-primary"
                                        title="Modificar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.marcas.estado', $marca->id) }}"
                                            method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="btn btn-outline-warning btn-sm"
                                                    title="Activar / Inactivar">
                                                <i class="bi {{ $marca->activo ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No hay marcas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>