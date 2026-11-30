{{-- resources/views/admin/categorias/create.blade.php --}}
<x-layouts.admin title="Nueva Categoría - City Farmacia">
    <h1 class="h3 mb-4"><i class="bi bi-plus-circle me-2"></i>Nueva Categoría</h1>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.categorias.store') }}">
                @csrf
                @include('admin.categorias._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar Categoría</button>
                    <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>