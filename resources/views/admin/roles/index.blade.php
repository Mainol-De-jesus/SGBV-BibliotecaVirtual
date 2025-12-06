@extends('layouts.admin')

@section('content')
<h2>Roles</h2>

<div class="d-flex justify-content-between mb-3">
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Crear nuevo rol
    </a>

    <a href="{{ route('admin.users.roles') }}" class="btn btn-warning">
        <i class="bi bi-person-check"></i> Asignar rol a usuarios
    </a>
</div>

<table class="table mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Rol</th>
        </tr>
    </thead>
    <tbody>
        @foreach($roles as $rol)
        <tr>
            <td>{{ $rol->id }}</td>
            <td>{{ $rol->name }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

