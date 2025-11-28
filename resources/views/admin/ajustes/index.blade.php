@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<div class="container py-4">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
            <h4 class="mb-0"><i class="fas fa-sliders-h me-2"></i>Configuración del Sistema</h4>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('ajustes.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <!-- Nombre -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold"><i class="fas fa-building me-1"></i>Nombre</label>
                        <input type="text" name="Nombre" class="form-control"
                               value="{{ old('Nombre', $ajustes->Nombre) }}" required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold"><i class="fas fa-envelope me-1"></i>Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $ajustes->email) }}" required>
                    </div>

                    <!-- Descripción -->
                    <div class="col-md-12">
                        <label class="form-label fw-bold"><i class="fas fa-align-left me-1"></i>Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3" required>{{ old('descripcion', $ajustes->descripcion) }}</textarea>
                    </div>

                    <!-- Dirección -->
                    <div class="col-md-12">
                        <label class="form-label fw-bold"><i class="fas fa-map-marker-alt me-1"></i>Dirección</label>
                        <textarea name="direccion" class="form-control" rows="2" required>{{ old('direccion', $ajustes->direccion) }}</textarea>
                    </div>

                    <!-- Teléfonos -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold"><i class="fas fa-phone me-1"></i>Teléfonos</label>
                        <input type="text" name="telefonos" class="form-control"
                               value="{{ old('telefonos', $ajustes->telefonos) }}" required>
                    </div>

                    <!-- Divisa -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold"><i class="fas fa-money-bill me-1"></i>Divisa</label>
                        <input type="text" name="divisa" class="form-control"
                               value="{{ old('divisa', $ajustes->divisa) }}" required>
                    </div>

                    <!-- Página Web -->
                    <div class="col-md-12">
                        <label class="form-label fw-bold"><i class="fas fa-globe me-1"></i>Página Web</label>
                        <input type="text" name="pagina_web" class="form-control"
                               value="{{ old('pagina_web', $ajustes->pagina_web) }}" required>
                    </div>

                    <!-- Logo -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold"><i class="fas fa-image me-1"></i>Logo</label>
                        <input type="file" name="logo" class="form-control" accept="image/*" onchange="previewLogo(event)">

                        <div class="mt-2 text-center">
                            <img id="logoPreview"
                                 src="{{ $ajustes->logo ? asset('uploads/ajustes/'.$ajustes->logo) : '#' }}"
                                 class="img-fluid rounded shadow {{ $ajustes->logo ? '' : 'd-none' }}"
                                 style="max-height: 140px;">
                        </div>
                    </div>

                    <!-- Imagen Login -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold"><i class="fas fa-lock me-1"></i>Imagen Login</label>
                        <input type="file" name="imagen_login" class="form-control" accept="image/*" onchange="previewLogin(event)">

                        <div class="mt-2 text-center">
                            <img id="loginPreview"
                                 src="{{ $ajustes->imagen_login ? asset('uploads/ajustes/'.$ajustes->imagen_login) : '#' }}"
                                 class="img-fluid rounded shadow {{ $ajustes->imagen_login ? '' : 'd-none' }}"
                                 style="max-height: 140px;">
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold">
                        <i class="fas fa-save me-2"></i>Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewLogo(event) {
        const img = document.getElementById('logoPreview');
        img.src = URL.createObjectURL(event.target.files[0]);
        img.classList.remove('d-none');
    }

    function previewLogin(event) {
        const img = document.getElementById('loginPreview');
        img.src = URL.createObjectURL(event.target.files[0]);
        img.classList.remove('d-none');
    }
</script>
@endsection