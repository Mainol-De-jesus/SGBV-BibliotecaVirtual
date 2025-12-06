@extends('layouts.admin')

@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-4">Registrar Docente</h2>

    <form action="{{ route('admin.docentes.store') }}" method="POST">
        @csrf
        @include('admin.docentes.form')
    </form>

</div>
@endsection
