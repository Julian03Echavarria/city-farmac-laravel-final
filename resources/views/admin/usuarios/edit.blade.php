<x-layouts.admin title="Editar Usuario - City Farmacia">
    <h1 class="h3 mb-4"><i class="bi bi-pencil me-2"></i>Editar Usuario #{{ $usuario['id'] }}</h1>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.usuarios.update', $usuario['id']) }}">
                @csrf
                @method('PUT')
                @include('admin.usuarios._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>