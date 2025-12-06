<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Recurso;
use App\Models\HistorialPrestamoGeneral;
use App\Models\HistorialPrestamoUser;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // --- Reservas recientes ---
        $reservas = Reserva::with(['usuario', 'recurso'])
            ->latest()
            ->take(5)
            ->get();

        // --- Recursos disponibles ---
        $total_recursos = Recurso::sum('cantidad');
        $total_prestados = Recurso::where('cantidad', '<', 1)->count();
        $disponibles = Recurso::where('cantidad', '>', 0)->count();

        // --- Historial por usuario (buscador) ---
        $buscar = $request->input('buscar');

        $historial_user = HistorialPrestamoUser::with('prestamo.usuario')
            ->when($buscar, function ($query) use ($buscar) {
                $query->whereHas('prestamo.usuario', function ($q) use ($buscar) {
                    $q->where('name', 'like', "%$buscar%")
                      ->orWhere('email', 'like', "%$buscar%");
                });
            })
            ->paginate(10);

        // --- Historial general con selección de cantidad ---
        $cantidad = $request->input('cantidad', 10);

        $historial_general = HistorialPrestamoGeneral::with('prestamo.recurso')
            ->paginate($cantidad);

        return view('admin.dashboard', compact(
            'reservas',
            'total_recursos',
            'total_prestados',
            'disponibles',
            'historial_user',
            'buscar',
            'cantidad',
            'historial_general'
        ));
    }
}
