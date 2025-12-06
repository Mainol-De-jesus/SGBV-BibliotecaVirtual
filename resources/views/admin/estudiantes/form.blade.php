<div class="row">
    <div class="col-md-6 mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control"
               value="{{ old('nombre', $estudiante->nombre ?? '') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Cédula</label>
        <input type="text" name="cedula" class="form-control"
               value="{{ old('cedula', $estudiante->cedula ?? '') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Matrícula</label>
        <input type="text" name="matricula" class="form-control"
               value="{{ old('matricula', $estudiante->matricula ?? '') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Teléfono</label>
        <input type="text" name="telefono" class="form-control"
               value="{{ old('telefono', $estudiante->telefono ?? '') }}" required>
    </div>

    <div class="col-md-12 mb-3">
        <label>Dirección</label>
        <textarea name="direccion" class="form-control" required>{{ old('direccion', $estudiante->direccion ?? '') }}</textarea>
    </div>
</div>
