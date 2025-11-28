@extends('layouts.admin')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

<div class="container py-4">

    <div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 750px;">

        <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
            <h4 class="mb-0">
                <i class="fas fa-eye"></i> Detalles del Recurso
            </h4>
        </div>

        <div class="card-body">

            <div class="text-center mb-3">
                @if ($recurso->imagen)
                    <img src="{{ asset('uploads/recursos/' . $recurso->imagen) }}"
                         width="200" height="260"
                         class="rounded shadow-sm object-fit-cover">
                @else
                    <span class="text-muted">Sin imagen</span>
                @endif
            </div>

            <h4 class="fw-bold text-primary">{{ $recurso->titulo }}</h4>

            <p><strong>Autor:</strong> {{ $recurso->autor->nombre }}</p>
            <p><strong>Editorial:</strong> {{ $recurso->editorial->nombre }}</p>
            <p><strong>Tipo:</strong> {{ $recurso->tipo->nombre }}</p>
            <p><strong>Cantidad:</strong> {{ $recurso->cantidad }}</p>

            <p><strong>Descripción:</strong></p>
            <p>{{ $recurso->descripcion ?? 'Sin descripción' }}</p>

            @if ($recurso->audio)
                <p class="mt-3"><strong>Audio:</strong></p>
                <audio controls>
                    <source src="{{ asset('uploads/audios/' . $recurso->audio) }}">
                </audio>
            @endif

            <div class="text-end mt-4">
                <a href="{{ route('admin.recursos.index') }}" class="btn btn-secondary">
                    Volver
                </a>
            </div>

        </div>
    </div>

</div>

@endsection
