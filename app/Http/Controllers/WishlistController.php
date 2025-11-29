<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function agregar($id)
    {
        Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'recurso_id' => $id
        ]);

        return back()->with('status', 'Recurso agregado a la lista de deseos.');
    }
}
