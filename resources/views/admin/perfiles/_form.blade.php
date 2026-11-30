<div class="mb-3">
    <label for="perf-nombre" class="form-label fw-semibold">Nombre del perfil <span class="text-danger">*</span></label>
    <input type="text" id="perf-nombre" name="nombre" value="{{ old('nombre', $perfil['nombre'] ?? '') }}" class="form-control" required>
</div>

<div class="mb-3">
    <span class="form-label d-block fw-semibold">Secciones del panel a las que tiene acceso</span>
    <div class="row g-2 mt-1">
        @php
            $seleccionadas = old('secciones', $perfil['secciones'] ?? []);
        @endphp
        @foreach ($seccionesPanel as $clave => $etiqueta)
            <div class="col-md-4">
                <div class="form-check">
                    <input type="checkbox"
                           id="sec-{{ $clave }}"
                           name="secciones[]"
                           value="{{ $clave }}"
                           class="form-check-input"
                           @checked(in_array($clave, $seleccionadas, true))>
                    <label for="sec-{{ $clave }}" class="form-check-label">{{ $etiqueta }}</label>
                </div>
            </div>
        @endforeach
    </div>
</div>