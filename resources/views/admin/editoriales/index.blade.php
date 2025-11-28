@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<div class="container py-4">

    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold text-primary"><i class="fas fa-building me-2"></i>Editoriales</h2>

        <a href="{{ route('admin.editoriales.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Nueva Editorial
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>País</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($editoriales as $editorial)
                        <tr>
                            <td>{{ $editorial->id }}</td>
                            <td>{{ $editorial->nombre }}</td>
                            <td>{{ $editorial->pais }}</td>
                            <td class="text-end">

                                <a href="{{ route('admin.editoriales.edit', $editorial) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.editoriales.destroy', $editorial) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('¿Eliminar editorial?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-3">
                {{ $editoriales->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
