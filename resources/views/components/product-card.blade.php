@props(['producto'])

@php
    $comentarios = collect($producto['comentarios'] ?? []);
    $promedio = $comentarios->count() > 0
        ? round($comentarios->avg('puntaje'), 1)
        : 0;
@endphp

<article class="card h-100 shadow-sm border-0">
    <img src="{{ asset('img/' . $producto['imagen']) }}" class="card-img-top" alt="{{ $producto['nombre'] }}">
    <div class="card-body d-flex flex-column">
        <small class="text-muted text-uppercase fw-bold">{{ $producto['marca'] }}</small>
        <h2 class="card-title my-2 fs-6">{{ $producto['nombre'] }}</h2>
        <p class="text-muted small mb-2">{{ $producto['categoria'] }}</p>

        <div class="mb-2">
            <x-rating :score="$promedio" />
        </div>

        <p class="fw-bold fs-5 text-success mt-auto mb-3">
            ${{ number_format((float) $producto['precio'], 2, ',', '.') }}
        </p>

        <a href="{{ route('productos.show', ['id' => $producto['id']]) }}" class="btn btn-outline-success btn-sm w-100">
            Ver detalle
        </a>
    </div>
</article>