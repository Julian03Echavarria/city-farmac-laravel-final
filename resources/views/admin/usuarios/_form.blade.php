<div class="row g-3">
    <div class="col-md-6">
        <label for="usr-nombre" class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
        <input type="text" id="usr-nombre" name="nombre" value="{{ old('nombre', $usuario['nombre'] ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label for="usr-email" class="form-label fw-semibold">Correo electrónico <span class="text-danger">*</span></label>
        <input type="email" id="usr-email" name="email" value="{{ old('email', $usuario['email'] ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label for="usr-password" class="form-label fw-semibold">Contraseña @if(!$usuario)<span class="text-danger">*</span>@endif</label>
        <input type="password" id="usr-password" name="password" class="form-control" @if(!$usuario) required @endif>
    </div>
    <div class="col-md-6">
        <label for="usr-perfil" class="form-label fw-semibold">Perfil <span class="text-danger">*</span></label>
        <select id="usr-perfil" name="perfil" class="form-select" required>
            <option value="">Seleccioná un perfil</option>
            @foreach ($perfiles as $perf)
                <option value="{{ $perf['nombre'] }}" @selected(old('perfil', $usuario['perfil'] ?? '') === $perf['nombre'])>{{ $perf['nombre'] }}</option>
            @endforeach
        </select>
    </div>
</div>