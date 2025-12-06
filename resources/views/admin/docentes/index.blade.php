@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Listado de Docentes</h2>
        <a href="{{ route('admin.docentes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Docente
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Cédula</th>
                    <th>Código</th>
                    <th>Teléfono</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($docentes as $docente)
                <tr>
                    <td>{{ $docente->nombre }}</td>
                    <td>{{ $docente->cedula }}</td>
                    <td>{{ $docente->codigo_maestro }}</td>
                    <td>{{ $docente->telefono }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.docentes.show', $docente) }}" class="btn btn-sm btn-info">Ver</a>
                        <a href="{{ route('admin.docentes.edit', $docente) }}" class="btn btn-sm btn-warning">Editar</a>

                        <form action="{{ route('admin.docentes.destroy', $docente) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('¿Eliminar este docente?')" class="btn btn-sm btn-danger">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-3">
            {{ $docentes->links() }}
        </div>

    </div>
</div>
@endsection
