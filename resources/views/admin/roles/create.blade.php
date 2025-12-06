@extends('layouts.admin')

@section('content')
<h2>Crear Rol</h2>

<form method="POST" action="{{ route('admin.roles.store') }}">
    @csrf

    <div class="mb-3">
        <label>Nombre del Rol</label>
        <input type="text" name="name" class="form-control">
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <button class="btn btn-success">Guardar</button>
</form>
@endsection
