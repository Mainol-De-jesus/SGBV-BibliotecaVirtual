<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recurso;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
   public function index(Request $request)
{
    $query = Recurso::with(['autor', 'editorial', 'tipo']);

    if ($request->filled('buscar')) {
        $query->where('titulo', 'like', '%' . $request->buscar . '%');
    }

    $recursos = $query->paginate(9);

    return view('home', compact('recursos'));
}

}
