@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="fw-bold mb-4 text-center">
        <i class="bi bi-journal-text"></i> Mis Préstamos
    </h2>

    @forelse($prestamos as $p)
        <div class="card shadow-sm mb-3 rounded-4">
            <div class="card-body">

                <h5 class="fw-bold">{{ $p->recurso->titulo ?? 'Recurso eliminado' }}</h5>

                <p class="text-muted mb-1">
                    <strong>Fecha préstamo:</strong> {{ $p->created_at->format('d/m/Y') }}
                </p>

                <p class="text-muted mb-1">
                    <strong>Estado:</strong> 
                    <span class="badge bg-primary">{{ $p->estado }}</span>
                </p>

            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">
            No tienes préstamos registrados.
        </div>
    @endforelse

</div>
@endsection
