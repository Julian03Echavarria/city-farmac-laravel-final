<x-layouts.admin title="Gestión de Usuarios - City Farmacia">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800"><i class="bi bi-people me-2"></i>Gestión de Usuarios</h1>
            <p class="text-muted mb-0">Administrá las cuentas de acceso al sistema y sus perfiles.</p>
        </div>
        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-success shadow-sm">
            <i class="bi bi-person-plus me-1"></i>Nuevo Usuario
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-3">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Correo Electrónico</th>
                            <th scope="col">Perfil</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="text-end pe-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usuarios as $usr)
                            <tr>
                                <td class="ps-3 fw-bold">#{{ $usr->id }}</td>
                                <td class="fw-semibold">{{ $usr->name }}</td>
                                <td class="text-muted">{{ $usr->email }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $usr->perfil?->nombre ?? 'Sin perfil' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($usr->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-danger">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.usuarios.edit', $usr->id) }}"
                                           class="btn btn-outline-primary"
                                           title="Modificar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.usuarios.estado', $usr->id) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="btn btn-outline-warning btn-sm"
                                                    title="Activar / Inactivar">
                                                <i class="bi {{ $usr->activo ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No hay usuarios registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>