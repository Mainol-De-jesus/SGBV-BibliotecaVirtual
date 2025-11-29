<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Recurso;
use Illuminate\Support\Facades\Auth;

class ReservaController extends Controller
{
    public function reservar($id)
    {
        $recurso = Recurso::findOrFail($id);

        Reserva::create([
            'user_id' => Auth::id(),
            'recurso_id' => $recurso->id,
            'fecha_reserva' => now(),
            'estado' => 'pendiente'
        ]);

        return back()->with('status', 'Reserva creada correctamente.');
    }
}
