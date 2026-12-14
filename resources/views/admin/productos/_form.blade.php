<div class="row g-3">
    <div class="col-md-6">
        <label for="prod-nombre" class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
        <input type="text" id="prod-nombre" name="nombre" value="{{ old('nombre', $producto['nombre'] ?? '') }}" class="form-control" required>
         @error('nombre') 
         <small class="text-danger">{{ $message }}</small>
         @enderror
    </div>
   
    <div class="col-md-6">
        <label for="prod-modelo" class="form-label fw-semibold">Modelo <span class="text-danger">*</span></label>
        <input type="text" id="prod-modelo" name="modelo" value="{{ old('modelo', $producto['modelo'] ?? '') }}" class="form-control" required>
         @error('modelo') 
         <small class="text-danger">{{ $message }}</small>
         @enderror
    </div>


    <div class="col-md-4">
        <label for="prod-precio" class="form-label fw-semibold">Precio <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" id="prod-precio" name="precio" value="{{ old('precio', $producto['precio'] ?? '') }}" class="form-control" required>
         @error('precio') 
         <small class="text-danger">{{ $message }}</small>
         @enderror
    </div>

    <div class="col-md-4">
        <label for="prod-categoria" class="form-label fw-semibold">Categoría <span class="text-danger">*</span></label>
        <select id="prod-categoria" name="categoria_id" class="form-select" required>
            <option value="">Seleccioná una categoría</option>
            @foreach ($categorias as $cat)
                <option value="{{ $cat->id }}" @selected((string) old('categoria_id', $producto->categoria_id ?? '') === (string) $cat->id)>{{ $cat->nombre }}</option>
            @endforeach
        </select>
        @error('categoria_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="prod-marca" class="form-label fw-semibold">Marca <span class="text-danger">*</span></label>
        <select id="prod-marca" name="marca_id" class="form-select" required>
            <option value="">Seleccioná una marca</option>
            @foreach ($marcas as $marca)
                <option value="{{ $marca->id }}" @selected((string) old('marca_id', $producto->marca_id ?? '') === (string) $marca->id)>{{ $marca->nombre }}</option>
            @endforeach
        </select>
        @error('marca_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="prod-imagen" class="form-label fw-semibold">Imagen (archivo en public/img) <span class="text-danger">*</span></label>
        <input type="file" id="prod-imagen" name="imagen" accept="image/*" class="form-control">
         @error('imagen') 
         <small class="text-danger">{{ $message }}</small>
         @enderror
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check mb-2">
            <input type="checkbox" id="prod-destacado" name="destacado" value="1" class="form-check-input" @checked(old('destacado', $producto['destacado'] ?? false))>
            <label for="prod-destacado" class="form-check-label fw-semibold">Producto destacado</label>
        </div>
    </div>
    <div class="col-12">
        <label for="prod-descripcion" class="form-label fw-semibold">Descripción <span class="text-danger">*</span></label>
        <textarea id="prod-descripcion" name="descripcion" rows="3" class="form-control" required>{{ old('descripcion', $producto['descripcion'] ?? '') }}</textarea>
         @error('descripcion') 
         <small class="text-danger">{{ $message }}</small>
         @enderror
    </div>
</div>