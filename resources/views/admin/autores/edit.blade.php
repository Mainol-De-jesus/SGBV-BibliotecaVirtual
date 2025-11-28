@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<div class="container py-4">

    <!-- Tarjeta principal -->
    <div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 600px;">
        
        <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
            <h4 class="mb-0">
                <i class="fas fa-user-edit me-2"></i>Editar Autor
            </h4>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.autores.update', $autore) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nombre -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-user me-1"></i>Nombre
                    </label>
                    <input type="text" name="nombre"
                           class="form-control"
                           value="{{ old('nombre', $autore->nombre) }}"
                           required>
                </div>

                <!-- Nacionalidad -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-flag me-1"></i>Nacionalidad
                    </label>
                    <input type="text" name="nacionalidad"
                           class="form-control"
                           value="{{ old('nacionalidad', $autore->nacionalidad) }}"
                           required>
                </div>

                <!-- Botones -->
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('admin.autores.index') }}"
                       class="btn btn-secondary fw-bold px-4">
                        <i class="fas fa-arrow-left me-1"></i>Cancelar
                    </a>

                    <button class="btn btn-success fw-bold px-4">
                        <i class="fas fa-save me-1"></i>Guardar Cambios
                    </button>

                </div>
            </form>
        </div>
    </div>

</div>
@endsection
