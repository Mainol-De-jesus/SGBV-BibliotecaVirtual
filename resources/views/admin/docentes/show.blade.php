@extends('layouts.admin')

@section('content')
<div class="container py-4">

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h3 class="fw-bold mb-3">{{ $docente->nombre }}</h3>

            <p><strong>Cédula:</strong> {{ $docente->cedula }}</p>
            <p><strong>Código maestro:</strong> {{ $docente->codigo_maestro }}</p>
            <p><strong>Teléfono:</strong> {{ $docente->telefono }}</p>
            <p><strong>Dirección:</strong> {{ $docente->direccion }}</p>

            <a href="{{ route('admin.docentes.index') }}" class="btn btn-secondary mt-3">Volver</a>

        </div>
    </div>

</div>
@endsection
