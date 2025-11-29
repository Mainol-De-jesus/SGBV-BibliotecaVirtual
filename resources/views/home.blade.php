@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- TÍTULO --}}
    <h2 class="mb-4 text-center fw-bold">
        📚 Biblioteca Virtual
    </h2>

    {{-- BARRA DE BÚSQUEDA --}}
    <form method="GET" action="{{ route('home') }}" class="mb-4">
        <div class="input-group">
            <input type="text"
                   name="buscar"
                   class="form-control"
                   placeholder="Buscar recursos por título, autor o categoría..."
                   value="{{ request('buscar') }}">

            <button class="btn btn-primary">
                <i class="bi bi-search"></i> Buscar
            </button>
        </div>
    </form>

    {{-- LISTADO DE RECURSOS --}}
    <div class="row">

        @forelse($recursos as $recurso)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100 rounded-4 border-0">

                    {{-- IMAGEN DEL RECURSO --}}
                    @php
                        $imagen = $recurso->imagen
                            ? asset('storage/' . $recurso->imagen)
                            : asset('images/placeholder.png');
                    @endphp

                    <img src="{{ $imagen }}"
                         class="card-img-top rounded-top-4"
                         style="height: 220px; object-fit: cover;"
                         alt="Imagen del recurso">

                    <div class="card-body d-flex flex-column">

                        {{-- TÍTULO --}}
                        <h5 class="card-title fw-bold">
                            {{ $recurso->titulo }}
                        </h5>

                        {{-- AUTOR --}}
                        <p class="text-muted mb-1">
                            <strong>Autor:</strong> {{ $recurso->autor->nombre }}
                        </p>

                        {{-- EDITORIAL --}}
                        <p class="text-muted mb-1">
                            <strong>Editorial:</strong> {{ $recurso->editorial->nombre }}
                        </p>

                        {{-- TIPO --}}
                        <p class="text-muted">
                            <strong>Tipo:</strong> {{ $recurso->tipo->nombre }}
                        </p>

                        <hr>

                        {{-- BOTONES SOLO PARA AUTENTICADOS --}}
                        @auth
                            <div class="mt-auto">

                                {{-- RESERVAR --}}
                                <form action="{{ route('reservar', $recurso->id) }}"
                                      method="POST" class="d-grid mb-2">
                                    @csrf
                                    <button class="btn btn-success w-100">
                                        <i class="bi bi-calendar-check"></i>
                                        Reservar
                                    </button>
                                </form>

                                {{-- AÑADIR AL CARRITO --}}
                                <form action="{{ route('carrito.agregar', $recurso->id) }}"
                                      method="POST" class="d-grid mb-2">
                                    @csrf
                                    <button class="btn btn-warning text-white w-100">
                                        <i class="bi bi-cart-plus"></i>
                                        Añadir al carrito
                                    </button>
                                </form>

                                {{-- LISTA DE DESEOS --}}
                                <form action="{{ route('wishlist.agregar', $recurso->id) }}"
                                      method="POST" class="d-grid">
                                    @csrf
                                    <button class="btn btn-secondary w-100">
                                        <i class="bi bi-heart"></i>
                                        Lista de deseos
                                    </button>
                                </form>

                            </div>
                        @endauth

                        {{-- MENSAJE PARA INVITADOS --}}
                        @guest
                            <div class="alert alert-info text-center mt-3">
                                <small>
                                    <a href="{{ route('login') }}" class="fw-bold">
                                        Inicia sesión
                                    </a>
                                    para reservar o añadir recursos.
                                </small>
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

    {{-- PAGINACIÓN --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $recursos->links() }}
    </div>

</div>
@endsection
