<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="mb-3">
            <label class="form-label fw-bold">Nombre</label>
            <input type="text" name="nombre" class="form-control"
                value="{{ old('nombre', $docente->nombre ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Cédula</label>
            <input type="text" name="cedula" class="form-control"
                value="{{ old('cedula', $docente->cedula ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Código de Maestro</label>
            <input type="text" name="codigo_maestro" class="form-control"
                value="{{ old('codigo_maestro', $docente->codigo_maestro ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Teléfono</label>
            <input type="text" name="telefono" class="form-control"
                value="{{ old('telefono', $docente->telefono ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Dirección</label>
            <textarea name="direccion" class="form-control" rows="3">{{ old('direccion', $docente->direccion ?? '') }}</textarea>
        </div>

        <button class="btn btn-primary px-4">
            <i class="bi bi-save"></i> Guardar
        </button>

    </div>
</div>
