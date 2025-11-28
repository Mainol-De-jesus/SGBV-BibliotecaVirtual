@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

<div class="container py-4">

    <div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 600px;">

        <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
            <h4 class="mb-0">
                <i class="fas fa-edit"></i> Editar Tipo de Recurso
            </h4>
        </div>

        <div class="card-body px-4 py-4">

            {{-- Mensajes de validación --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Por favor corrige los siguientes errores:</strong>
                    <ul class="mt-2 mb-0">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

           <form action="{{ route('admin.tipos_recursos.update', $tipo) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="fw-bold text-secondary">Nombre del Tipo</label>
                    <input type="text" name="nombre"
                           value="{{ old('nombre', $tipo->nombre) }}"
                           class="form-control rounded-3"
                           required>
                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('admin.tipos_recursos.index') }}"
                       class="btn btn-secondary rounded-3 px-4 shadow-sm">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>

                    <button type="submit"
                            class="btn btn-primary rounded-3 px-4 shadow-sm">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
