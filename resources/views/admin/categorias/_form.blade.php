{{-- resources/views/admin/categorias/_form.blade.php --}}
<div class="row g-3">
    <div class="col-md-6">
        <label for="cat-nombre" class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
        <input type="text" id="cat-nombre" name="nombre" value="{{ old('nombre', $categoria['nombre'] ?? '') }}" class="form-control" required>
         @error('nombre') 
         <small class="text-danger">{{ $message }}</small>
         @enderror
    </div>
    <div class="col-md-6">
        <label for="cat-padre" class="form-label fw-semibold">Categoría padre (opcional)</label>
        <select id="cat-padre" name="categoria_padre_id" class="form-select">
            <option value="">Ninguna (Categoría principal)</option>
            @foreach ($padres as $padre)
                <option value="{{ $padre['id'] }}" @selected((string) old('categoria_padre_id', $categoria['categoria_padre_id'] ?? '') === (string) $padre['id'])>
                    {{ $padre['nombre'] }}
                </option>
            @endforeach
        </select>
         @error('categoria_padre_id') 
         <small class="text-danger">{{ $message }}</small>
         @enderror
    </div>
</div>