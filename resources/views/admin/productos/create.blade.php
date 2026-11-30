{{-- resources/views/admin/productos/create.blade.php --}}
<x-layouts.admin title="Nuevo Producto - City Farmacia">
    <h1 class="h3 mb-4"><i class="bi bi-plus-circle me-2"></i>Nuevo Producto</h1>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.productos.store') }}">
                @csrf
                @include('admin.productos._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Guardar Producto</button>
                    <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>