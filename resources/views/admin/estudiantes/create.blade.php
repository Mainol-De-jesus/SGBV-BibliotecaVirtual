@extends('layouts.admin')

@section('content')
<div class="container">
    <h3>Registrar Estudiante</h3>

    <form action="{{ route('admin.estudiantes.store') }}" method="POST">
        @csrf

        @include('admin.estudiantes.form')

        <button class="btn btn-primary mt-3">Guardar</button>
        <a href="{{ route('admin.estudiantes.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>
@endsection
