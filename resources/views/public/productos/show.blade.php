@php
    $imagenUrl = $producto->imagen
        ? (\Illuminate\Support\Str::startsWith($producto->imagen, 'productos/')
            ? \Illuminate\Support\Facades\Storage::url($producto->imagen)
            : asset('img/' . $producto->imagen))
        : asset('img/placeholder.png');
@endphp

<x-layouts.public :title="$producto->nombre . ' - City Farmac'">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('productos.index') }}" class="text-success text-decoration-none">Productos</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $producto->nombre }}</li>
        </ol>
    </nav>

    <!-- FICHA DEL PRODUCTO -->
    <article class="card shadow-sm border-0 mb-5">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-5 text-center mb-4 mb-md-0">
                    <img src="{{ $imagenUrl }}"
                         class="img-fluid rounded shadow-sm"
                         alt="{{ $producto->nombre }}"
                         style="max-height: 350px; object-fit: contain;">
                </div>

                <div class="col-md-7">
                    <span class="badge bg-secondary text-uppercase mb-2">{{ $producto->marca?->nombre ?? 'Sin marca' }}</span>
                    <h1 class="h2 fw-bold mb-2">{{ $producto->nombre }}</h1>

                    <div class="mb-3">
                        <x-rating :score="$promedio" />
                        <span class="text-muted ms-2 small">({{ number_format($promedio, 1) }} de 5 estrellas)</span>
                    </div>

                    <p class="text-success fw-bold display-6 mb-3">
                        ${{ number_format((float) $producto->precio, 2, ',', '.') }}
                    </p>

                    <p class="text-muted mb-3">
                        Modelo: <strong>{{ $producto->modelo }}</strong><br>
                        Categoría: <strong>{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</strong><br>
                        Disponibilidad: <span class="badge bg-success">En Stock</span>
                    </p>

                    <p class="mb-4">{{ $producto->descripcion }}</p>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                        <a href="{{ route('contacto') }}" class="btn btn-success btn-lg px-4 me-md-2">
                            <i class="bi bi-chat-dots me-2"></i>Consultar por este producto
                        </a>
                        <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                            Volver al catálogo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <div class="row">
        <!-- COMENTARIOS -->
        <section class="col-lg-7 mb-4" aria-label="Opiniones de clientes">
            <h2 class="h4 fw-bold mb-4"><i class="bi bi-chat-left-text me-2"></i>Opiniones de clientes</h2>

            @if ($comentariosAprobados->isNotEmpty())
                <div class="d-flex flex-column gap-3">
                    @foreach ($comentariosAprobados as $comentario)
                        <div class="card shadow-sm border-0 bg-light">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h3 class="h6 fw-bold mb-0">{{ $comentario->email }}</h3>
                                    <small class="text-muted">
                                        {{ $comentario->created_at ? $comentario->created_at->format('d/m/Y') : 'Reciente' }}
                                    </small>
                                </div>
                                <div class="mb-2">
                                    <x-rating :score="$comentario->puntaje" />
                                </div>
                                <p class="card-text text-secondary mb-0">{{ $comentario->comentario }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info border-0 shadow-sm">
                    <i class="bi bi-info-circle me-2"></i>Aún no hay comentarios aprobados para este producto. ¡Sé el primero en opinar!
                </div>
            @endif
        </section>

        <!-- FORMULARIO -->
        <section class="col-lg-5" aria-label="Dejar opinión">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h2 class="h5 mb-0"><i class="bi bi-pencil-square me-2"></i>Dejá tu opinión</h2>
                </div>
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
                    <form action="{{ route('productos.comentarios.store', ['id' => $producto->id]) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email_comentario" class="form-label fw-semibold">Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email_comentario" name="email" value="{{ old('email') }}" required placeholder="ejemplo@correo.com">
                        </div>

                        <div class="mb-3">
                            <label for="puntaje" class="form-label fw-semibold">Puntaje / Calificación <span class="text-danger">*</span></label>
                            <select class="form-select" id="puntaje" name="puntaje" required>
                                <option value="" @selected(!old('puntaje')) disabled>-- Seleccioná una nota --</option>
                                <option value="5" @selected((int) old('puntaje') === 5)>5 Estrellas - Excelente</option>
                                <option value="4" @selected((int) old('puntaje') === 4)>4 Estrellas - Muy Bueno</option>
                                <option value="3" @selected((int) old('puntaje') === 3)>3 Estrellas - Bueno</option>
                                <option value="2" @selected((int) old('puntaje') === 2)>2 Estrellas - Regular</option>
                                <option value="1" @selected((int) old('puntaje') === 1)>1 Estrella - Malo</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="mensaje_comentario" class="form-label fw-semibold">Comentario <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="mensaje_comentario" name="comentario" rows="3" required placeholder="¿Qué te pareció el producto?">{{ old('comentario') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Enviar Comentario</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</x-layouts.public>