@extends('layouts.admin')

@section('widject')

<style>
    .widget-card {
        border-radius: 18px;
        transition: .3s;
    }
    .widget-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(0,0,0,0.15);
    }
    .widget-icon {
        font-size: 45px;
        opacity: 0.3;
    }
</style>

<div class="container">

    {{-- TÍTULO PRINCIPAL --}}
    <h2 class="mb-4 fw-bold">📚 Panel de Control – Biblioteca</h2>


    {{-- ============================
         WIDGETS ESTADÍSTICOS
    ============================= --}}
    <div class="row mb-4">

        {{-- Total recursos --}}
        <div class="col-md-4">
            <div class="card shadow-sm widget-card p-3 text-center">
                <div class="d-flex justify-content-between">
                    <h5>Total Recursos</h5>
                    <i class="bi bi-archive widget-icon text-primary"></i>
                </div>
                <h2 class="text-primary fw-bold">{{ $total_recursos }}</h2>
            </div>
        </div>

        {{-- Disponibles --}}
        <div class="col-md-4">
            <div class="card shadow-sm widget-card p-3 text-center">
                <div class="d-flex justify-content-between">
                    <h5>Disponibles</h5>
                    <i class="bi bi-check-circle widget-icon text-success"></i>
                </div>
                <h2 class="text-success fw-bold">{{ $disponibles }}</h2>
            </div>
        </div>

        {{-- Agotados --}}
        <div class="col-md-4">
            <div class="card shadow-sm widget-card p-3 text-center">
                <div class="d-flex justify-content-between">
                    <h5>Agotados</h5>
                    <i class="bi bi-x-circle widget-icon text-danger"></i>
                </div>
                <h2 class="text-danger fw-bold">{{ $total_prestados }}</h2>
            </div>
        </div>

    </div>



    {{-- ============================
            RESERVAS RECIENTES
    ============================= --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            📌 Reservas recientes
        </div>

        <div class="card-body p-0">

            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Usuario</th>
                        <th>Recurso</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($reservas as $r)
                    <tr>
                        <td>{{ $r->usuario->name }}</td>
                        <td>{{ $r->recurso->titulo }}</td>
                        <td>{{ $r->fecha_reserva }}</td>
                        <td><span class="badge bg-warning">{{ $r->estado }}</span></td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>



    {{-- ============================
            HISTORIAL POR USUARIO
    ============================= --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <strong>🧑‍💼 Historial por usuario</strong>

            <form class="d-flex" method="GET">
                <input type="text" name="buscar" class="form-control me-2"
                       placeholder="Buscar usuario..." value="{{ $buscar }}">
                <button class="btn btn-light">Buscar</button>
            </form>
        </div>

        <div class="card-body p-0">

            <table class="table table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Fecha</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($historial_user as $h)
                    <tr>
                        <td>{{ $h->prestamo->usuario->name }}</td>
                        <td>{{ $h->accion }}</td>
                        <td>{{ $h->created_at }}</td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

            <div class="p-3">
                {{ $historial_user->appends(['buscar' => $buscar])->links() }}
            </div>

        </div>
    </div>



    {{-- ============================
            HISTORIAL GENERAL
    ============================= --}}
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
            <strong>📘 Historial general</strong>

            <form method="GET" class="d-flex">
                <select name="cantidad" class="form-select" onchange="this.form.submit()">
                    <option value="10" {{ $cantidad == 10 ? 'selected' : '' }}>10</option>
                    <option value="20" {{ $cantidad == 20 ? 'selected' : '' }}>20</option>
                    <option value="30" {{ $cantidad == 30 ? 'selected' : '' }}>30</option>
                </select>
            </form>
        </div>

        <div class="card-body p-0">

            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Recurso</th>
                        <th>Detalle</th>
                        <th>Fecha</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($historial_general as $g)
                    <tr>
                        <td>{{ $g->prestamo->recurso->titulo }}</td>
                        <td>{{ $g->detalle }}</td>
                        <td>{{ $g->created_at }}</td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

            <div class="p-3">
                {{ $historial_general->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
