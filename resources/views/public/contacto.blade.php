<x-layouts.public title="Contáctenos - City Farmac">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center py-3">
                    <h1 class="h3 card-title mb-0"><i class="bi bi-envelope-paper me-2"></i>Contáctenos</h1>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted text-center mb-4">Dejanos tu consulta y nos pondremos en contacto a la brevedad.</p>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('contacto.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nombre_apellido" class="form-label fw-semibold">Nombre y Apellido <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nombre_apellido" name="nombre_apellido" value="{{ old('nombre_apellido') }}" placeholder="Ej: Juan Pérez" required minlength="3">
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="ejemplo@correo.com" required>
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label fw-semibold">Teléfono <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej: 1112345678" required pattern="[0-9]{8,15}">
                            <div class="form-text">Solo números, entre 8 y 15 dígitos.</div>
                        </div>

                        <div class="mb-3">
                            <label for="area" class="form-label fw-semibold">Área de la Empresa <span class="text-danger">*</span></label>
                            <select class="form-select" id="area" name="area" required>
                                <option value="" @selected(!old('area')) disabled>-- Seleccioná un área --</option>
                                <option value="ventas" @selected(old('area') === 'ventas')>Ventas y Pedidos</option>
                                <option value="atencion" @selected(old('area') === 'atencion')>Atención al Cliente</option>
                                <option value="farmacia" @selected(old('area') === 'farmacia')>Consultas Farmacéuticas</option>
                                <option value="rrhh" @selected(old('area') === 'rrhh')>Recursos Humanos</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="comentario" class="form-label fw-semibold">Comentario <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="comentario" name="comentario" rows="4" placeholder="Escribí tu mensaje acá..." required minlength="10">{{ old('comentario') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">
                            <i class="bi bi-send-fill me-2"></i>Enviar Mensaje
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.public>