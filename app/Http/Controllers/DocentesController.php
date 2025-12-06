<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use Illuminate\Http\Request;

class DocentesController extends Controller
{
    // LISTAR DOCENTES
    public function index()
    {
        $docentes = Docente::latest()->paginate(10);
        return view('admin.docentes.index', compact('docentes'));
    }

    // FORMULARIO DE CREAR
    public function create()
    {
        return view('admin.docentes.create');
    }

    // GUARDAR NUEVO DOCENTE
    public function store(Request $request)
    {
        $request->validate([
            'nombre'         => 'required|string|max:255',
            'cedula'         => 'required|string|max:20|unique:docentes,cedula',
            'codigo_maestro' => 'required|string|max:20|unique:docentes,codigo_maestro',
            'telefono'       => 'nullable|string|max:20',
            'direccion'      => 'nullable|string|max:255',
        ]);

        Docente::create($request->all());

        return redirect()->route('admin.docentes.index')
            ->with('success', 'Docente registrado correctamente.');
    }

    // MOSTRAR UN DOCENTE
    public function show(Docente $docente)
    {
        return view('admin.docentes.show', compact('docente'));
    }

    // FORMULARIO EDITAR
    public function edit(Docente $docente)
    {
        return view('admin.docentes.edit', compact('docente'));
    }

    // ACTUALIZAR DOCENTE
    public function update(Request $request, Docente $docente)
    {
        $request->validate([
            'nombre'         => 'required|string|max:255',
            'cedula'         => 'required|string|max:20|unique:docentes,cedula,' . $docente->id,
            'codigo_maestro' => 'required|string|max:20|unique:docentes,codigo_maestro,' . $docente->id,
            'telefono'       => 'nullable|string|max:20',
            'direccion'      => 'nullable|string|max:255',
        ]);

        $docente->update($request->all());

        return redirect()->route('admin.docentes.index')
            ->with('success', 'Docente actualizado correctamente.');
    }

    // ELIMINAR DOCENTE
    public function destroy(Docente $docente)
    {
        $docente->delete();

        return redirect()->route('admin.docentes.index')
            ->with('success', 'Docente eliminado correctamente.');
    }
}
