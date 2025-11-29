<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Recurso;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    public function agregar($id)
    {
        Carrito::firstOrCreate([
            'user_id' => Auth::id(),
            'recurso_id' => $id
        ]);

        return back()->with('status', 'Recurso agregado al carrito.');
    }
}
