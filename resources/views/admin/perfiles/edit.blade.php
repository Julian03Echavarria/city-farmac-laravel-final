<x-layouts.admin title="Editar Perfil - City Farmacia">
    <h1 class="h3 mb-4"><i class="bi bi-pencil me-2"></i>Editar Perfil #{{ $perfil['id'] }}</h1>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.perfiles.update', $perfil['id']) }}">
                @csrf
                @method('PUT')
                @include('admin.perfiles._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar Perfil</button>
                    <a href="{{ route('admin.perfiles.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>