@extends('layouts.admin')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

<div class="container py-4">

    <div class="d-flex justify-content-between mb-4">
        <h3 class="fw-bold text-primary">
            <i class="fas fa-book"></i> Recursos
        </h3>

        <a href="{{ route('admin.recursos.create') }}" class="btn btn-primary rounded-3 shadow-sm">
            <i class="fas fa-plus"></i> Nuevo Recurso
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success rounded-3 shadow-sm">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Imagen</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Editorial</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($recursos as $recurso)
                        <tr>
                            <td>
                                @if ($recurso->imagen)
                                    <img src="{{ asset('uploads/recursos/' . $recurso->imagen) }}"
                                         width="65" height="85"
                                         class="rounded border shadow-sm object-fit-cover">
                                @else
                                    <span class="text-muted">Sin imagen</span>
                                @endif
                            </td>

                            <td>{{ $recurso->titulo }}</td>
                            <td>{{ $recurso->autor->nombre }}</td>
                            <td>{{ $recurso->editorial->nombre }}</td>
                            <td>{{ $recurso->tipo->nombre }}</td>
                            <td><span class="badge bg-primary">{{ $recurso->cantidad }}</span></td>

                            <td class="text-end">

                                <a href="{{ route('admin.recursos.show', $recurso) }}"
                                   class="btn btn-info btn-sm rounded-3 me-1">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('admin.recursos.edit', $recurso) }}"
                                   class="btn btn-warning btn-sm rounded-3 me-1">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.recursos.destroy', $recurso) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm rounded-3"
                                            onclick="return confirm('¿Eliminar este recurso?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

            <div class="mt-3">
                {{ $recursos->links() }}
            </div>

        </div>
    </div>
</div>

@endsection

