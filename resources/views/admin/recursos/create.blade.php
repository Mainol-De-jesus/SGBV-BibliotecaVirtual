@extends('layouts.admin')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

<div class="container py-4">

    <div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 750px;">

        <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
            <h4 class="mb-0">
                <i class="fas fa-plus-circle"></i> Nuevo Recurso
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

            <form action="{{ route('admin.recursos.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="fw-bold">Título</label>
                    <input type="text" name="titulo" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Autor</label>
                    <select name="autor_id" class="form-control" required>
                        <option value="">Seleccione</option>
                        @foreach ($autores as $a)
                            <option value="{{ $a->id }}">{{ $a->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Editorial</label>
                    <select name="editorial_id" class="form-control" required>
                        <option value="">Seleccione</option>
                        @foreach ($editoriales as $e)
                            <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Tipo de Recurso</label>
                    <select name="tipo_recurso_id" class="form-control" required>
                        <option value="">Seleccione</option>
                        @foreach ($tipos as $t)
                            <option value="{{ $t->id }}">{{ $t->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Cantidad</label>
                    <input type="number" name="cantidad" class="form-control" min="1" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Imagen</label>
                    <input type="file" name="imagen" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Audio (mp3, wav, ogg)</label>
                    <input type="file" name="audio" class="form-control" accept=".mp3,.wav,.ogg">
                </div>

                <div class="d-flex justify-content-between">

                    <a href="{{ route('admin.recursos.index') }}" class="btn btn-secondary">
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
