@extends('layouts.app')

@section('content')

<style>
    .hero {
        background: linear-gradient(135deg, #4c6ef5, #15aabf);
        padding: 80px 0;
        border-radius: 20px;
        color: white;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .search-box input {
        height: 55px;
        border-radius: 30px;
        padding-left: 25px;
        font-size: 17px;
    }

    .search-box button {
        border-radius: 30px;
        padding: 10px 28px;
        font-size: 18px;
    }

    .recurso-card {
        transition: transform .2s, box-shadow .2s;
        border-radius: 20px !important;
    }

    .recurso-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

</style>

<div class="container mt-4">

    {{-- HERO PRINCIPAL --}}
    <div class="hero mb-5">
        <h1 class="fw-bold display-5 mb-3">
            📚 Biblioteca Virtual
        </h1>
        <p class="lead opacity-75">
            Explora miles de recursos, reserva libros y gestiona tus lecturas de forma cómoda y moderna.
        </p>
    </div>

    {{-- BUSCADOR MODERNO --}}
    <form method="GET" action="{{ route('home') }}" class="mb-5">
        <div class="search-box d-flex justify-content-center">
            <div class="input-group w-75 shadow-sm">
                <input 
                    type="text"
                    name="buscar"
                    class="form-control"
                    placeholder="🔍 Buscar título, autor o categoría..."
                    value="{{ request('buscar') }}"
                >
                <button class="btn btn-primary">
                    Buscar
                </button>
            </div>
        </div>
    </form>

    {{-- LISTADO --}}
    <div class="row">
        @forelse($recursos as $recurso)
        <div class="col-md-4 mb-4">
            <div class="card recurso-card shadow-sm border-0 h-100">

                @php
                    $imagen = $recurso->imagen
                        ? asset('uploads/recursos/' . $recurso->imagen)
                        : asset('images/placeholder.png');
                @endphp

                <img src="{{ $imagen }}" 
                     class="card-img-top" 
                     style="height: 230px; object-fit: cover; border-radius: 20px 20px 0 0;"
                     alt="Imagen">

                <div class="card-body d-flex flex-column">

                    <h5 class="fw-bold">{{ $recurso->titulo }}</h5>

                    @if($recurso->autor)
                    <p class="text-muted mb-1">
                        <i class="bi bi-person"></i> {{ $recurso->autor->nombre }}
                    </p>
                    @endif

                    @if($recurso->editorial)
                    <p class="text-muted mb-1">
                        <i class="bi bi-building"></i> {{ $recurso->editorial->nombre }}
                    </p>
                    @endif

                    @if($recurso->tipo)
                    <p class="text-muted mb-2">
                        <i class="bi bi-tags"></i> {{ $recurso->tipo->nombre }}
                    </p>
                    @endif

                    <hr>

                    @auth
                    <div class="mt-auto">
                        <form action="{{ route('reservar', $recurso->id) }}" method="POST" class="d-grid mb-2">
                            @csrf
                            <button class="btn btn-success rounded-pill">
                                <i class="bi bi-calendar-check"></i> Reservar
                            </button>
                        </form>

                        <form action="{{ route('carrito.agregar', $recurso->id) }}" method="POST" class="d-grid mb-2">
                            @csrf
                            <button class="btn btn-warning text-white rounded-pill">
                                <i class="bi bi-cart-plus"></i> Añadir al carrito
                            </button>
                        </form>

                        <form action="{{ route('wishlist.agregar', $recurso->id) }}" method="POST" class="d-grid">
                            @csrf
                            <button class="btn btn-secondary rounded-pill">
                                <i class="bi bi-heart"></i> Lista de deseos
                            </button>
                        </form>
                    </div>
                    @endauth

                    @guest
                    <div class="alert alert-info text-center mt-3">
                        <small>🔐 <a href="{{ route('login') }}" class="fw-bold">Inicia sesión</a> para reservar recursos.</small>
                    </div>
                    @endguest

                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">
                No se encontraron recursos.
            </div>
        </div>
        @endforelse
    </div>

    {{-- Paginación --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $recursos->links() }}
    </div>

</div>

@endsection
