@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<div class="container py-4">

    <div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 700px;">

        <!-- Encabezado -->
        <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
            <h4 class="mb-0">
                <i class="fas fa-building me-2"></i>Detalle de la Editorial
            </h4>
        </div>

        <!-- Cuerpo -->
        <div class="card-body p-4">

            <div class="row g-3">
                <div class="col-12">
                    <label class="fw-bold text-secondary">
                        <i class="fas fa-tag me-1"></i>Nombre
                    </label>
                    <div class="border rounded p-2 bg-light">
                        {{ $editorial->nombre }}
                    </div>
                </div>

                <div class="col-12">
                    <label class="fw-bold text-secondary">
                        <i class="fas fa-flag me-1"></i>País
                    </label>
                    <div class="border rounded p-2 bg-light">
                        {{ $editorial->pais ?? '—' }}
                    </div>
                </div>

                <!-- (Opcional) campos adicionales -->
                @if(isset($editorial->created_at))
                    <div class="col-12">
                        <label class="fw-bold text-secondary">
                            <i class="fas fa-calendar-alt me-1"></i>Creado
                        </label>
                        <div class="border rounded p-2 bg-light">
                            {{ $editorial->created_at->format('d M Y H:i') }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Acciones -->
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.editoriales.index') }}" class="btn btn-secondary fw-bold px-4">
                    <i class="fas fa-arrow-left me-1"></i>Volver
                </a>

                <a href="{{ route('admin.editoriales.edit', $editorial) }}" class="btn btn-warning fw-bold px-4 text-dark">
                    <i class="fas fa-edit me-1"></i>Editar
                </a>

                <form action="{{ route('admin.editoriales.destroy', $editorial) }}" method="POST" onsubmit="return confirm('¿Eliminar editorial?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger fw-bold px-4">
                        <i class="fas fa-trash me-1"></i>Eliminar
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>
@endsection
