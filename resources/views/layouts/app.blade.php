<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Biblioteca Virtual') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body { font-family: 'Inter', sans-serif !important; background: #f8f9fa; }
        .navbar { border-bottom: 1px solid #eaeaea; }
    </style>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
        <div class="container">

            <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
                📚 Biblioteca Virtual
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div id="navContent" class="collapse navbar-collapse">

                <ul class="navbar-nav me-auto"></ul>

<ul class="navbar-nav ms-auto">

    @auth

        {{-- BOTÓN MIS PRÉSTAMOS --}}
        <li class="nav-item me-3">
            <a class="nav-link fw-semibold" href="{{ route('historial.index') }}">
                <i class="bi bi-journal-text"></i> Mis Préstamos
            </a>
        </li>

        {{-- BOTÓN ADMIN (solo si tiene rol Administrador) --}}
        @if(auth()->user()->hasRole('Administrador'))
            <li class="nav-item me-3">
                <a class="nav-link fw-semibold text-danger" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-shield-lock"></i> Admin
                </a>
            </li>
        @endif

        {{-- CARRITO --}}
        <li class="nav-item me-3">
            <a class="nav-link" href="{{ route('carrito.index') }}">
                <i class="bi bi-cart"></i> Carrito
            </a>
        </li>

        {{-- WISHLIST --}}
        <li class="nav-item me-3">
            <a class="nav-link" href="{{ route('wishlist.index') }}">
                <i class="bi bi-heart"></i> Favoritos
            </a>
        </li>

        {{-- DROPDOWN USUARIO --}}
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle fw-bold" href="#"
                data-bs-toggle="dropdown">
                {{ Auth::user()->name }}
            </a>

            <div class="dropdown-menu dropdown-menu-end">

                <a class="dropdown-item"
                   href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Cerrar sesión
                </a>

                <form id="logout-form"
                      action="{{ route('logout') }}"
                      method="POST"
                      class="d-none">
                    @csrf
                </form>

            </div>
        </li>
    @endauth

    @guest
        <li class="nav-item">
            <a class="nav-link fw-bold" href="{{ route('login') }}">Iniciar sesión</a>
        </li>
        <li class="nav-item">
            <a class="nav-link fw-bold" href="{{ route('register') }}">Registrarse</a>
        </li>
    @endguest

</ul>

            </div>

        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>
</body>
</html>
