@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3 class="mb-4">🛒 Mi Carrito</h3>

    @if($items->isEmpty())
        <div class="alert alert-warning">Tu carrito está vacío.</div>
    @else

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Recurso</th>
                    <th>Autor</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $item->recurso->titulo }}</td>
                        <td>{{ $item->recurso->autor->nombre }}</td>
                        <td>
                            <form action="{{ route('carrito.reservar.uno', $item->recurso_id) }}" method="POST">
                                @csrf
                                <button class="btn btn-success btn-sm">Reservar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <form action="{{ route('carrito.reservar.todos') }}" method="POST">
            @csrf
            <button class="btn btn-primary">
                Reservar Todo
            </button>
        </form>

    @endif
</div>
@endsection
