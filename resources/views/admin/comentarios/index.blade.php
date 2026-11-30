<x-layouts.admin title="Moderación de Comentarios - City Farmacia">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800"><i class="bi bi-chat-left-text me-2"></i>Moderación de Comentarios</h1>
            <p class="text-muted mb-0">Aprobá o desaprobá las opiniones enviadas por los clientes.</p>
        </div>
        <div class="btn-group btn-group-sm" role="group" aria-label="Filtrar comentarios">
            <a href="{{ route('admin.comentarios.index', ['estado' => 'todos']) }}" class="btn @if($estadoFiltro === 'todos') btn-dark @else btn-outline-dark @endif">Todos</a>
            <a href="{{ route('admin.comentarios.index', ['estado' => 'activos']) }}" class="btn @if($estadoFiltro === 'activos') btn-success @else btn-outline-success @endif">Activos</a>
            <a href="{{ route('admin.comentarios.index', ['estado' => 'inactivos']) }}" class="btn @if($estadoFiltro === 'inactivos') btn-secondary @else btn-outline-secondary @endif">Inactivos</a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-3">ID</th>
                            <th scope="col">Producto</th>
                            <th scope="col">Usuario</th>
                            <th scope="col">Ranking</th>
                            <th scope="col">Comentario</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="text-end pe-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($comentarios as $com)
                            <tr>
                                <td class="ps-3 fw-bold">#{{ $com['id'] }}</td>
                                <td class="fw-semibold text-secondary">{{ $com['producto'] }}</td>
                                <td>{{ $com['usuario'] }}</td>
                                <td><x-rating :score="$com['puntaje']" /></td>
                                <td><small class="text-muted">{{ $com['mensaje'] }}</small></td>
                                <td><small class="text-muted">{{ $com['fecha'] ?? '' }}</small></td>
                                <td>
                                    @if ($com['estado'] === 'Aprobado')
                                        <span class="badge bg-success">Aprobado</span>
                                    @elseif ($com['estado'] === 'Pendiente')
                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                    @else
                                        <span class="badge bg-danger">Rechazado</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <form action="{{ route('admin.comentarios.update', $com['id']) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-outline-success btn-sm" title="Aprobar / Desaprobar">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.comentarios.destroy', $com['id']) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Desaprobar">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No hay comentarios para mostrar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>