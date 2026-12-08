{{-- resources/views/admin/productos/edit.blade.php --}}
<x-layouts.admin title="Editar Producto - City Farmacia">
    <h1 class="h3 mb-4"><i class="bi bi-pencil me-2"></i>Editar Producto #{{ $producto['id'] }}</h1>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
                 @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('admin.productos.update', $producto['id']) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.productos._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                    <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>