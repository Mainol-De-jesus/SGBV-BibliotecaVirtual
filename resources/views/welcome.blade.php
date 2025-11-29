<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biblioteca Virtual</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#">
            📚 Biblioteca Virtual
        </a>

        <div class="ms-auto">
            <a href="{{ route('login') }}" class="btn btn-primary px-4">
                Iniciar Sesión
            </a>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="bg-primary text-white text-center py-5">
    <div class="container">
        <h1 class="display-5 fw-bold">Bienvenido a la Biblioteca Virtual</h1>
        <p class="lead mt-3 opacity-75">
            Explora recursos, reserva libros y gestiona tus lecturas fácilmente.
        </p>
    </div>
</section>

{{-- CARRUSEL --}}
<div class="container mt-5">

    <h2 class="text-center fw-bold mb-4 text-primary">Recursos destacados</h2>

    @if (count($recursos) > 0)

    <div id="carouselRecursos" class="carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner">

            @foreach($recursos as $index => $recurso)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    <div class="d-flex justify-content-center">

                        <div class="card shadow-lg border-0" style="width: 24rem;">

                            {{-- IMAGEN --}}
                            <img
                                src="{{ asset('uploads/recursos/' . $recurso->imagen) }}"
                                class="card-img-top rounded-top"
                                style="height: 300px; object-fit: cover;"
                                onerror="this.src='/placeholder.jpg';"
                            >

                            <div class="card-body">
                                <h5 class="card-title fw-bold">{{ $recurso->titulo }}</h5>

                                <p class="card-text text-muted">
                                    {{ Str::limit($recurso->descripcion, 120) }}
                                </p>

                                <a href="{{ route('admin.recursos.show', $recurso->id) }}"
                                   class="btn btn-primary w-100 mt-2">
                                    Ver detalles
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>

        {{-- Controles --}}
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselRecursos" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselRecursos" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>

    @else
        <p class="text-center text-muted">No hay recursos disponibles aún.</p>
    @endif

</div>

{{-- FOOTER --}}
<footer class="bg-dark text-white text-center py-4 mt-5">
    <p class="mb-0">&copy; {{ date('Y') }} Biblioteca Virtual - Todos los derechos reservados.</p>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
