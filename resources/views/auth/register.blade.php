@extends('layouts.app')

@section('title', 'Registro')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">

                    <h3 class="text-center mb-4 fw-bold text-primary">Crear Cuenta</h3>

                    {{-- Mensajes de error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Por favor revisa los siguientes errores:</strong>
                            <ul class="mt-2 mb-0 ps-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register.post') }}" method="POST" class="needs-validation" novalidate>
                        @csrf

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nombre completo</label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="form-control form-control-lg"
                                   required>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Correo electrónico</label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control form-control-lg"
                                   required>
                        </div>

                        {{-- Tipo de Usuario --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tipo de usuario</label>
                            <select name="tipo_usuario"
                                    id="tipo_usuario"
                                    class="form-select form-select-lg"
                                    required>
                                <option value="">Seleccione...</option>
                                <option value="estudiante" {{ old('tipo_usuario') == 'estudiante' ? 'selected' : '' }}>Estudiante</option>
                                <option value="docente" {{ old('tipo_usuario') == 'docente' ? 'selected' : '' }}>Docente</option>
                            </select>
                        </div>

                        {{-- Campos para Estudiante --}}
                        <div id="estudiante_fields" class="d-none">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Cédula del estudiante</label>
                                <input type="text"
                                       name="cedula"
                                       value="{{ old('cedula') }}"
                                       class="form-control form-control-lg">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Matrícula</label>
                                <input type="text"
                                       name="matricula"
                                       value="{{ old('matricula') }}"
                                       class="form-control form-control-lg">
                            </div>
                        </div>

                        {{-- Campos para Docente --}}
                        <div id="docente_fields" class="d-none">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Código de maestro</label>
                                <input type="text"
                                       name="codigo_maestro"
                                       value="{{ old('codigo_maestro') }}"
                                       class="form-control form-control-lg">
                            </div>
                        </div>

                        {{-- Contraseña --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Contraseña</label>
                            <input type="password"
                                   name="password"
                                   class="form-control form-control-lg"
                                   required>
                        </div>

                        {{-- Confirmación --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Confirmar contraseña</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control form-control-lg"
                                   required>
                        </div>

                        {{-- Botón --}}
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                            Registrarse
                        </button>

                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="text-decoration-none">
                                ¿Ya tienes una cuenta? Iniciar sesión
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

{{-- Script para mostrar campos dinámicos --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tipo = document.getElementById('tipo_usuario');
    const estudianteFields = document.getElementById('estudiante_fields');
    const docenteFields = document.getElementById('docente_fields');

    function toggleFields() {
        if (tipo.value === 'estudiante') {
            estudianteFields.classList.remove('d-none');
            docenteFields.classList.add('d-none');
        } else if (tipo.value === 'docente') {
            docenteFields.classList.remove('d-none');
            estudianteFields.classList.add('d-none');
        } else {
            estudianteFields.classList.add('d-none');
            docenteFields.classList.add('d-none');
        }
    }

    tipo.addEventListener('change', toggleFields);
    toggleFields(); // Para mantener selección en validación
});
</script>
@endsection
