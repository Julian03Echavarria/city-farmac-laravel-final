<x-layouts.admin title="Nuevo Perfil - City Farmacia">
    <h1 class="h3 mb-4"><i class="bi bi-plus-circle me-2"></i>Nuevo Perfil</h1>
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
            <form method="POST" action="{{ route('admin.perfiles.store') }}">
                @csrf
                @include('admin.perfiles._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-dark">Guardar Perfil</button>
                    <a href="{{ route('admin.perfiles.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>