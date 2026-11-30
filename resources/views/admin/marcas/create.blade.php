<x-layouts.admin title="Nueva Marca - City Farmacia">
    <h1 class="h3 mb-4"><i class="bi bi-plus-circle me-2"></i>Nueva Marca</h1>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.marcas.store') }}">
                @csrf
                @include('admin.marcas._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-warning text-dark">Guardar Marca</button>
                    <a href="{{ route('admin.marcas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>