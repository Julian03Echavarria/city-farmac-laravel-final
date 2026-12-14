<x-layouts.admin title="Gestión de Perfiles - City Farmacia">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800"><i class="bi bi-shield-check me-2"></i>Gestión de Perfiles</h1>
            <p class="text-muted mb-0">Configurá los niveles de acceso y permisos del panel.</p>
        </div>
        <a href="{{ route('admin.perfiles.create') }}" class="btn btn-dark shadow-sm">
            <i class="bi bi-plus-circle me-1"></i>Nuevo Perfil
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-3">ID</th>
                            <th scope="col">Nombre del Perfil</th>
                            <th scope="col">Secciones Habilitadas</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="text-end pe-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($perfiles as $perf)
                            @php
                                $secciones = is_array($perf->secciones) ? $perf->secciones : [];
                            @endphp
                            <tr>
                                <td class="ps-3 fw-bold">#{{ $perf->id }}</td>
                                <td class="fw-semibold text-dark">{{ $perf->nombre }}</td>
                                <td class="text-muted">
                                    <small>{{ count($secciones) > 0 ? implode(', ', $secciones) : 'Ninguna' }}</small>
                                </td>
                                <td>
                                    @if ($perf->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.perfiles.edit', $perf->id) }}"
                                           class="btn btn-outline-primary"
                                           title="Modificar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.perfiles.estado', $perf->id) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="btn btn-outline-warning btn-sm"
                                                    title="Activar / Inactivar">
                                                <i class="bi {{ $perf->activo ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No hay perfiles registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>