@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

<div class="container py-4">

    <div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 600px;">
        
        <!-- Encabezado -->
        <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
            <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Editar Editorial</h4>
        </div>

        <!-- Cuerpo -->
        <div class="card-body">

            <form action="{{ route('admin.editoriales.update', $editorial) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="fw-bold text-secondary">Nombre</label>
                    <input type="text" name="nombre" value="{{ $editorial->nombre }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-secondary">País</label>
                    <input type="text" name="pais" value="{{ $editorial->pais }}" class="form-control">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.editoriales.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>

            </form>

        </div>

    </div>

</div>
@endsection
