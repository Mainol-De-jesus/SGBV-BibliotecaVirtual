<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recurso;

class HomeController extends Controller
{
    public function __construct()
    {
        // El home es público
        $this->middleware('auth')->except(['home']);
    }

    /**
     * Página principal (pública)
     */
    public function home(Request $request)
    {
        return $this->buscarRecursos($request);
    }

    /**
     * Dashboard para usuarios autenticados (misma lógica)
     */
    public function index(Request $request)
    {
        return $this->buscarRecursos($request);
    }

    /**
     * MÉTODO UNIFICADO → realiza toda la búsqueda y paginación
     */
    private function buscarRecursos(Request $request)
    {
        $query = Recurso::with(['autor', 'editorial', 'tipo']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $query->where('titulo', 'LIKE', "%$buscar%")
                ->orWhereHas('autor', fn($q) => 
                    $q->where('nombre', 'LIKE', "%$buscar%"))
                ->orWhereHas('editorial', fn($q) => 
                    $q->where('nombre', 'LIKE', "%$buscar%"))
                ->orWhereHas('tipo', fn($q) => 
                    $q->where('nombre', 'LIKE', "%$buscar%"));
        }

        // 🔥 SIEMPRE PAGINACIÓN — NUNCA COLLECTION
        $recursos = $query->paginate(9)->withQueryString();

        return view('home', compact('recursos'));
    }
}
