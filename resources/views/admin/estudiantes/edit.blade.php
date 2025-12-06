@extends('layouts.admin')

@section('content')
<div class="container">
    <h3>Editar Estudiante</h3>

    <form action="{{ route('admin.estudiantes.update', $estudiante->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('admin.estudiantes.form')

        <button class="btn btn-primary mt-3">Actualizar</button>
        <a href="{{ route('admin.estudiantes.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>
@endsection
