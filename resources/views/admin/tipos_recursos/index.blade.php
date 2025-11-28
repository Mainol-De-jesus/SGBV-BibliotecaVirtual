@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary m-0">
            <i class="fas fa-layer-group"></i> Tipos de Recursos
        </h3>

        <a href="{{ route('admin.tipos_recursos.create') }}" class="btn btn-primary shadow-sm rounded-3">
            <i class="fas fa-plus"></i> Nuevo Tipo
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success shadow-sm rounded-3">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body px-4">

            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($tipos as $tipo)
                        <tr>
                            <td class="fw-bold text-secondary">{{ $tipo->id }}</td>
                            <td class="fw-semibold">{{ $tipo->nombre }}</td>

                            <td class="text-end">

                                <!-- Botón Editar -->
                                <a href="{{ route('admin.tipos_recursos.edit', $tipo) }}"
                                   class="btn btn-warning btn-sm rounded-3 shadow-sm me-1">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Botón Eliminar -->
                                <form action="{{ route('admin.tipos_recursos.destroy', $tipo) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm rounded-3 shadow-sm"
                                        onclick="return confirm('¿Eliminar tipo de recurso?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

            <div class="mt-3">
                {{ $tipos->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
