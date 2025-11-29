<?php

namespace App\Http\Controllers;

use App\Models\Recurso;

class WebController extends Controller
{
    public function home()
    {
        // Recuperar todos los recursos o solo los más recientes
        $recursos = Recurso::latest()->take(10)->get();

        return view('welcome', compact('recursos'));
    }
}
