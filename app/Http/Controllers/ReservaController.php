<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Recurso;
use App\Models\Prestamo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    /**
     * Crear una reserva
     */
    public function reservar($id)
    {
        $recurso = Recurso::findOrFail($id);

        Reserva::create([
            'user_id'       => Auth::id(),
            'recurso_id'    => $recurso->id,
            'fecha_reserva' => now(),
            'estado'        => 'pendiente'
        ]);

        return back()->with('status', 'Reserva creada correctamente.');
    }

    /**
     * Listar reservas con filtros
     */
    public function index(Request $request)
    {
        $query = Reserva::with(['user.estudiante', 'user.docente', 'recurso'])
                        ->orderBy('fecha_reserva', 'DESC');

        // FILTRO POR FECHAS
        if ($request->filled('desde')) {
            $query->whereDate('fecha_reserva', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('fecha_reserva', '<=', $request->hasta);
        }

        $reservas = $query->paginate(10);

        return view('admin.reservas.index', compact('reservas'));
    }

    /**
     * Crear préstamo desde la reserva
     */
    public function crearPrestamo(Request $request, $id)
    {
        $reserva = Reserva::findOrFail($id);

        Prestamo::create([
            'user_id'       => $reserva->user_id,
            'recurso_id'    => $reserva->recurso_id,
            'estudiante_id' => $reserva->user->estudiante->id ?? null,
            'docente_id'    => $reserva->user->docente->id ?? null,
            'fecha_inicio'  => now(),
            'fecha_fin'     => now()->addDays(7), // obligatorio en tu migración
            'estado'        => 'prestado',        // usar solo "prestado"
        ]);

        // Al crear préstamo, actualizamos la reserva
        $reserva->update(['estado' => 'aprobada']);

        return back()->with('success', 'Préstamo creado correctamente.');
    }
}
