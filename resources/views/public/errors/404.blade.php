<x-layouts.public title="Página no encontrada - City Farmac">
    <div class="my-5 text-center py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm border-0 p-4">
                    <div class="card-body">
                        <h1 class="display-1 fw-bold text-success">404</h1>
                        <i class="bi bi-exclamation-triangle display-3 text-warning my-3 d-block"></i>
                        <h2 class="fw-bold mb-3">Página no encontrada</h2>
                        <x-alert type="warning" message="La sección o el producto que estás buscando no existe, fue movido o cambió de dirección." />
                        <a href="{{ route('home') }}" class="btn btn-success btn-lg px-4 mt-2">
                            <i class="bi bi-house-door me-2"></i>Volver al Inicio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.public>