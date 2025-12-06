@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Listado de Estudiantes</h3>
        <a href="{{ route('admin.estudiantes.create') }}" class="btn btn-primary">Nuevo Estudiante</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Cédula</th>
                <th>Matrícula</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($estudiantes as $estudiante)
                <tr>
                    <td>{{ $estudiante->id }}</td>
                    <td>{{ $estudiante->nombre }}</td>
                    <td>{{ $estudiante->cedula }}</td>
                    <td>{{ $estudiante->matricula }}</td>
                    <td>{{ $estudiante->telefono }}</td>
                    <td>{{ $estudiante->direccion }}</td>
                    <td>
                        <a href="{{ route('admin.estudiantes.edit', $estudiante->id) }}" class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('admin.estudiantes.destroy', $estudiante->id) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('¿Seguro?')"
                                    class="btn btn-danger btn-sm">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
