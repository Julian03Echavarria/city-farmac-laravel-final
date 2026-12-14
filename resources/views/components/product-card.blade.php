@props(['producto'])

@php
    $imagenUrl = $producto->imagen
        ? (\Illuminate\Support\Str::startsWith($producto->imagen, 'productos/')
            ? \Illuminate\Support\Facades\Storage::url($producto->imagen)
            : asset('img/' . $producto->imagen))
        : asset('img/placeholder.png');
@endphp

<article class="card h-100 shadow-sm border-0">
    <img src="{{ $imagenUrl }}"
         class="card-img-top object-fit-contain p-2"
         style="height: 210px;"
         alt="{{ $producto->nombre }}">
    <div class="card-body d-flex flex-column">
        <small class="text-muted text-uppercase fw-bold">{{ $producto->marca?->nombre ?? 'Sin marca' }}</small>
        <h2 class="card-title my-2 fs-6">{{ $producto->nombre }}</h2>
        <p class="text-muted small mb-2">{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</p>

        <div class="mb-2">
            <x-rating :score="$producto->promedio ?? 0" />
        </div>

        <p class="fw-bold fs-5 text-success mt-auto mb-3">
            ${{ number_format((float) $producto->precio, 2, ',', '.') }}
        </p>

        <a href="{{ route('productos.show', ['id' => $producto->id]) }}" class="btn btn-outline-success btn-sm w-100">
            Ver detalle
        </a>
    </div>
</article>