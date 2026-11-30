<x-layouts.admin title="Panel de Control - City Farmacia">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="bi bi-speedometer2 me-2"></i>Panel de Control</h1>
        <span class="badge bg-success fs-6">Bienvenido/a Admin</span>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase text-muted fw-bold small">Productos</div>
                            <div class="h3 mb-0 fw-bold">{{ $conteos['productos'] }}</div>
                        </div>
                        <i class="bi bi-box-seam display-6 text-success"></i>
                    </div>
                    <a href="{{ route('admin.productos.index') }}" class="btn btn-sm btn-outline-success mt-3 w-100">Gestionar Productos</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase text-muted fw-bold small">Categorías</div>
                            <div class="h3 mb-0 fw-bold">{{ $conteos['categorias'] }}</div>
                        </div>
                        <i class="bi bi-tags display-6 text-primary"></i>
                    </div>
                    <a href="{{ route('admin.categorias.index') }}" class="btn btn-sm btn-outline-primary mt-3 w-100">Gestionar Categorías</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase text-muted fw-bold small">Marcas</div>
                            <div class="h3 mb-0 fw-bold">{{ $conteos['marcas'] }}</div>
                        </div>
                        <i class="bi bi-award display-6 text-warning"></i>
                    </div>
                    <a href="{{ route('admin.marcas.index') }}" class="btn btn-sm btn-outline-warning mt-3 w-100">Gestionar Marcas</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase text-muted fw-bold small">Comentarios</div>
                            <div class="h3 mb-0 fw-bold">{{ $conteos['comentarios'] }}</div>
                        </div>
                        <i class="bi bi-chat-left-text display-6 text-info"></i>
                    </div>
                    <a href="{{ route('admin.comentarios.index') }}" class="btn btn-sm btn-outline-info mt-3 w-100">Moderar Comentarios</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-secondary border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase text-muted fw-bold small">Usuarios</div>
                            <div class="h3 mb-0 fw-bold">{{ $conteos['usuarios'] }}</div>
                        </div>
                        <i class="bi bi-people display-6 text-secondary"></i>
                    </div>
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-sm btn-outline-secondary mt-3 w-100">Gestionar Usuarios</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-dark border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase text-muted fw-bold small">Perfiles</div>
                            <div class="h3 mb-0 fw-bold">{{ $conteos['perfiles'] }}</div>
                        </div>
                        <i class="bi bi-shield-check display-6 text-dark"></i>
                    </div>
                    <a href="{{ route('admin.perfiles.index') }}" class="btn btn-sm btn-outline-dark mt-3 w-100">Gestionar Perfiles</a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>