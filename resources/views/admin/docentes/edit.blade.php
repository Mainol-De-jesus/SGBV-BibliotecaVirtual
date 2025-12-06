@extends('layouts.admin')

@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-4">Editar Docente</h2>

    <form action="{{ route('docentes.update', $docente) }}" method="POST">
        @csrf
        @method('PUT')
        @include('docentes.form')
    </form>

</div>
@endsection
