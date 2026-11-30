{{-- resources/views/admin/productos/show.blade.php --}}
<x-layouts.admin title="Comentarios del Producto - City Farmacia">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Comentarios de: {{ $producto['nombre'] }}</h1>
        <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-secondary btn-sm">Volver a Productos</a>
    </div>

    @forelse ($producto['comentarios'] ?? [] as $com)
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <strong>{{ $com['usuario'] }}</strong>
                    <x-rating :score="$com['puntaje']" />
                </div>
                <p class="mb-0 text-muted">{{ $com['mensaje'] }}</p>
            </div>
        </div>
    @empty
        <div class="alert alert-light border">Este producto no tiene comentarios registrados.</div>
    @endforelse
</x-layouts.admin>