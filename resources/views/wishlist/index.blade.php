@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Mi Lista de Deseos</h2>

    @if ($items->isEmpty())
        <div class="alert alert-info">
            Tu lista de deseos está vacía.
        </div>
    @else
        <div class="row">
            @foreach ($items as $item)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                       @php
                            $imagen = $item->recurso->imagen
                                ? asset('uploads/recursos/' . $item->recurso->imagen)
                                : asset('images/placeholder.png');
                        @endphp

                        <img src="{{ $imagen }}" class="card-img-top" alt="Imagen del recurso">


                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $item->recurso->nombre }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($item->recurso->descripcion, 100) }}
                            </p>

                            <div class="mt-auto">
                                <form action="{{ route('reservar', $item->recurso->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-primary w-100 mb-2">Reservar</button>
                                </form>

                                <form action="{{ route('wishlist.remove', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger w-100">Eliminar</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
