<div class="row g-3">
    <div class="col-md-6">
        <label for="marca-nombre" class="form-label fw-semibold">Nombre de la marca <span class="text-danger">*</span></label>
        <input type="text" id="marca-nombre" name="nombre" value="{{ old('nombre', $marca['nombre'] ?? '') }}" class="form-control" required>
         @error('nombre') 
         <small class="text-danger">{{ $message }}</small>
         @enderror
    </div>
</div>