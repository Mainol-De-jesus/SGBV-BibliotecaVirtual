@extends('layouts.admin')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

<div class="container py-4">

    <div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 750px;">

        <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
            <h4 class="mb-0">
                <i class="fas fa-edit"></i> Editar Recurso
            </h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Corrige los siguientes errores:</strong>
                    <ul class="mt-2">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.recursos.update', $recurso) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="fw-bold">Título</label>
                    <input type="text" name="titulo" value="{{ $recurso->titulo }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Autor</label>
                    <select name="autor_id" class="form-control">
                        @foreach ($autores as $a)
                            <option value="{{ $a->id }}" {{ $a->id == $recurso->autor_id ? 'selected' : '' }}>
                                {{ $a->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Editorial</label>
                    <select name="editorial_id" class="form-control">
                        @foreach ($editoriales as $e)
                            <option value="{{ $e->id }}" {{ $e->id == $recurso->editorial_id ? 'selected' : '' }}>
                                {{ $e->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Tipo de Recurso</label>
                    <select name="tipo_recurso_id" class="form-control">
                        @foreach ($tipos as $t)
                            <option value="{{ $t->id }}" {{ $t->id == $recurso->tipo_recurso_id ? 'selected' : '' }}>
                                {{ $t->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Cantidad</label>
                    <input type="number" name="cantidad" class="form-control"
                           value="{{ $recurso->cantidad }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Descripción</label>
                    <textarea name="descripcion" class="form-control">{{ $recurso->descripcion }}</textarea>
                </div>

                <!-- Imagen actual -->
                <div class="mb-3">
                    <label class="fw-bold">Imagen actual</label>
                    <br>
                    @if ($recurso->imagen)
                        <img src="{{ asset('uploads/recursos/' . $recurso->imagen) }}"
                             width="120" height="160"
                             class="rounded border shadow-sm object-fit-cover">
                    @else
                        <span class="text-muted">Sin imagen</span>
                    @endif
                </div>

                <!-- Cambiar imagen -->
                <div class="mb-3">
                    <label class="fw-bold">Cambiar imagen</label>
                    <input type="file" name="imagen" class="form-control">
                </div>

                <!-- Cambiar audio -->
                <div class="mb-3">
                    <label class="fw-bold">Cambiar audio</label>
                    <input type="file" name="audio" class="form-control">
                </div>

                <div class="d-flex justify-content-between">

                    <a href="{{ route('admin.recursos.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button class="btn btn-success text-white">
                        Guardar Cambios
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

