<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Reserva;
use App\Models\Recurso;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    public function index()
    {
        $items = Carrito::with('recurso')
            ->where('user_id', Auth::id())
            ->get();

        return view('carrito.index', compact('items'));
    }

    public function agregar($id)
    {
        Carrito::firstOrCreate([
            'user_id' => Auth::id(),
            'recurso_id' => $id
        ]);

        return back()->with('status', 'Recurso agregado al carrito.');
    }

    public function reservarUno($id)
    {
        $item = Carrito::where('user_id', Auth::id())
                        ->where('recurso_id', $id)
                        ->firstOrFail();

        Reserva::create([
            'user_id' => Auth::id(),
            'recurso_id' => $id,
            'fecha_reserva' => now(),
            'estado' => 'pendiente'
        ]);

        $item->delete();

        return back()->with('status', 'Recurso reservado.');
    }

    public function reservarTodos()
    {
        $items = Carrito::where('user_id', Auth::id())->get();

        foreach ($items as $item) {
            Reserva::create([
                'user_id' => Auth::id(),
                'recurso_id' => $item->recurso_id,
                'fecha_reserva' => now(),
                'estado' => 'pendiente'
            ]);

            $item->delete();
        }

        return back()->with('status', 'Todos los recursos fueron reservados.');
    }
}
