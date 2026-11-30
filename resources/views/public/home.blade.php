<x-layouts.public title="Inicio - City Farmac">
    <div class="p-4 p-md-5 mb-4 rounded text-body-emphasis bg-body-secondary text-center">
        <h1 class="display-5 fw-bold text-success">Bienvenidos a City Farmac</h1>
        <p class="lead my-3">Tu red de farmacias y perfumerías de confianza.</p>
        <a href="{{ route('productos.index') }}" class="btn btn-success btn-lg">Ver Catálogo</a>
    </div>

    <h2 class="mb-4 text-secondary border-bottom pb-2">Productos Destacados</h2>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @forelse ($destacados as $prod)
            <div class="col">
                <x-product-card :producto="$prod" />
            </div>
        @empty
            <div class="col-12">
                <x-alert type="secondary" message="No hay productos para mostrar" />
            </div>
        @endforelse
    </div>
</x-layouts.public> 