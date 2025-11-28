@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<div class="container py-4">

    <div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 600px;">
        
        <!-- Encabezado -->
        <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
            <h4 class="mb-0">
                <i class="fas fa-user me-2"></i>Detalle del Autor
            </h4>
        </div>

        <!-- Cuerpo -->
        <div class="card-body p-4">

            <div class="mb-3">
                <label class="fw-bold text-secondary"><i class="fas fa-user me-1"></i>Nombre</label>
                <p class="border rounded p-2 bg-light">{{ $autore->nombre }}</p>
            </div>

            <div class="mb-3">
                <label class="fw-bold text-secondary"><i class="fas fa-flag me-1"></i>Nacionalidad</label>
                <p class="border rounded p-2 bg-light">{{ $autore->nacionalidad }}</p>
            </div>

            <!-- Botón Volver -->
            <div class="text-end mt-4">
                <a href="{{ route('admin.autores.index') }}" class="btn btn-secondary fw-bold px-4">
                    <i class="fas fa-arrow-left me-1"></i>Volver
                </a>
            </div>

        </div>

    </div>

</div>
@endsection
