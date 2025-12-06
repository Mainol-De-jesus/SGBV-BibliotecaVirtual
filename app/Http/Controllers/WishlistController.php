<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Reserva;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $items = Wishlist::with('recurso')
            ->where('user_id', Auth::id())
            ->get();

        return view('wishlist.index', compact('items'));
    }

    public function agregar($id)
    {
        Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'recurso_id' => $id
        ]);

        return back()->with('status', 'Recurso agregado a la lista de deseos.');
    }

    public function remove($id)
    {
        $item = Wishlist::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        $item->delete();

        return back()->with('status', 'Elemento eliminado de tu lista de deseos.');
    }

    public function reservarUno($id)
    {
        $item = Wishlist::where('user_id', Auth::id())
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
        $items = Wishlist::where('user_id', Auth::id())->get();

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
