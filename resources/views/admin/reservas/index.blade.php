@extends('layouts.admin')

@section('content')

<div class="container">

    <h2 class="mb-4 fw-bold">📌 Reservas recientes</h2>

    {{-- BUSCADOR POR FECHAS --}}
    <form method="GET" class="card p-3 shadow-sm mb-4">
        <div class="row">
            <div class="col-md-4">
                <label>Desde</label>
                <input type="date" name="desde" value="{{ request('desde') }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label>Hasta</label>
                <input type="date" name="hasta" value="{{ request('hasta') }}" class="form-control">
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary w-100">
                    <i class="fa-solid fa-magnifying-glass"></i> Buscar
                </button>
            </div>
        </div>
    </form>

    {{-- TABLA DE RESERVAS --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover m-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Usuario</th>
                        <th>Tipo</th>
                        <th>Datos</th>
                        <th>Recurso</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($reservas as $r)
                        <tr>
                            <td>{{ $r->id }}</td>

                            {{-- USUARIO --}}
                            <td>{{ $r->user->name }}</td>

                            {{-- TIPO USUARIO --}}
                            <td>
                                @if ($r->user->estudiante)
                                    <span class="badge bg-info">Estudiante</span>
                                @elseif ($r->user->docente)
                                    <span class="badge bg-success">Docente</span>
                                @else
                                    <span class="badge bg-secondary">Otro</span>
                                @endif
                            </td>

                            {{-- DATOS COMPLEMENTARIOS --}}
                            <td>
                                @if ($r->user->estudiante)
                                    <strong>Matrícula:</strong> {{ $r->user->estudiante->matricula }}<br>
                                    <strong>Cédula:</strong> {{ $r->user->estudiante->cedula }}
                                @elseif ($r->user->docente)
                                    <strong>Código:</strong> {{ $r->user->docente->codigo_maestro }}<br>
                                    <strong>Cédula:</strong> {{ $r->user->docente->cedula }}
                                @else
                                    <em>No disponible</em>
                                @endif
                            </td>

                            <td>{{ $r->recurso->titulo }}</td>
                            <td>{{ $r->fecha_reserva }}</td>

                            <td>
                                <span class="badge 
                                    @if($r->estado == 'pendiente') bg-warning 
                                    @elseif($r->estado == 'procesada') bg-success 
                                    @endif">
                                    {{ ucfirst($r->estado) }}
                                </span>
                            </td>

                            <td>
                                @if($r->estado == 'pendiente')
                                    <form action="{{ route('admin.reservas.prestamo', $r->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-primary btn-sm">
                                            <i class="fa-solid fa-handshake"></i> Prestar
                                        </button>
                                    </form>
                                @else
                                    <span class="text-success fw-bold">Completado</span>
                                @endif
                            </td>

                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $reservas->links() }}
    </div>

</div>

@endsection
