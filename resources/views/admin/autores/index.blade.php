@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<div class="container py-4">

    <!-- Card principal -->
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
            <h4 class="mb-0">
                <i class="fas fa-user-pen me-2"></i>Listado de Autores
            </h4>
        </div>

        <div class="card-body p-4">

            <!-- Botón crear -->
            <div class="text-end mb-3">
                <a href="{{ route('admin.autores.create') }}"
                   class="btn btn-success fw-bold px-3">
                    <i class="fas fa-plus-circle me-1"></i>Agregar Autor
                </a>
            </div>

            <!-- Mensaje de éxito -->
            @if (session('success'))
                <div class="alert alert-success shadow-sm fw-bold">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            <!-- Grid de tarjetas -->
            <div class="row g-4">

                @foreach ($autores as $autor)
                    <div class="col-md-6 col-lg-4">
                        <div class="card shadow-sm border-0 rounded-4 h-100">

                            <div class="card-body">
                                <h5 class="card-title fw-bold">
                                    <i class="fas fa-user me-1"></i>{{ $autor->nombre }}
                                </h5>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-flag me-1"></i>{{ $autor->nacionalidad ?? '—' }}
                                </p>

                                <hr>

                                <!-- Acciones -->
                                <div class="d-flex justify-content-between">

                                    <a href="{{ route('admin.autores.show', $autor) }}"
                                       class="text-primary fw-bold">
                                        <i class="fas fa-eye me-1"></i>Ver
                                    </a>

                                    <a href="{{ route('admin.autores.edit', $autor) }}"
                                       class="text-warning fw-bold">
                                        <i class="fas fa-edit me-1"></i>Editar
                                    </a>

                                    <form action="{{ route('admin.autores.destroy', $autor) }}"
                                          method="POST" onsubmit="return confirm('¿Eliminar autor?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-link text-danger fw-bold p-0">
                                            <i class="fas fa-trash me-1"></i>Eliminar
                                        </button>
                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            <!-- Paginación -->
            <div class="mt-4">
                {{ $autores->links() }}
            </div>

        </div>

    </div>

</div>
@endsection
