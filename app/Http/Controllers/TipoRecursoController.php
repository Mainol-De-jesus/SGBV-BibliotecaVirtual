<?php

namespace App\Http\Controllers;

use App\Models\TipoRecurso;
use Illuminate\Http\Request;

class TipoRecursoController extends Controller
{
    public function index()
    {
        $tipos = TipoRecurso::paginate(10);
        return view('admin.tipos_recursos.index', compact('tipos'));
    }

    public function create()
    {
        return view('admin.tipos_recursos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        TipoRecurso::create($request->all());

        return redirect()
            ->route('admin.tipos_recursos.index')
            ->with('success', 'Tipo de recurso creado.');
    }

    public function edit(TipoRecurso $tipo)
    {
        return view('admin.tipos_recursos.edit', compact('tipo'));
    }

    public function update(Request $request, TipoRecurso $tipo)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        $tipo->update($request->all());

        return redirect()
            ->route('admin.tipos_recursos.index')
            ->with('success', 'Tipo actualizado.');
    }

    public function destroy(TipoRecurso $tipo)
    {
        $tipo->delete();

        return redirect()
            ->route('admin.tipos_recursos.index')
            ->with('success', 'Tipo eliminado.');
    }
}

