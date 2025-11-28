@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

<div class="container py-4">

    <div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 600px;">
        <div class="card-header bg-primary text-white text-center py-3 rounded-top-4">
            <h4 class="mb-0"><i class="fas fa-building me-2"></i>Crear Editorial</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.editoriales.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="fw-bold text-secondary">Nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-secondary">País</label>
                    <input type="text" name="pais" class="form-control">
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('admin.editoriales.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button class="btn btn-primary">
                        Guardar
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
