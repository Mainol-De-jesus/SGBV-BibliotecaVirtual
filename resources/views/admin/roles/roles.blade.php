@extends('layouts.admin')

@section('content')
<h2>Asignar Roles a Usuarios</h2>

<table class="table">
    <thead>
        <tr>
            <th>Usuario</th>
            <th>Roles</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>

        @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>

            <td>
                <form action="{{ route('admin.users.roles.update', $user) }}" method="POST">
                    @csrf

                    <select name="roles[]" class="form-select" multiple>
                        @foreach($roles as $rol)
                            <option value="{{ $rol->name }}"
                                @if($user->hasRole($rol->name)) selected @endif>
                                {{ $rol->name }}
                            </option>
                        @endforeach
                    </select>

                    <button class="btn btn-primary btn-sm mt-2">Actualizar</button>
                </form>
            </td>

            <td>
                @foreach($user->roles as $rol)
                    <span class="badge bg-info">{{ $rol->name }}</span>
                @endforeach
            </td>

        </tr>
        @endforeach
        
    </tbody>
</table>
@endsection
