<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudiantesController extends Controller
{
    /**
     * Mostrar listado de estudiantes
     */
    public function index()
    {
        $estudiantes = Estudiante::orderBy('id', 'DESC')->paginate(10);

        return view('admin.estudiantes.index', compact('estudiantes'));
    }

    /**
     * Formulario de creación
     */
    public function create()
    {
        return view('admin.estudiantes.create');
    }

    /**
     * Guardar estudiante
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'cedula' => 'required|string|max:20|unique:estudiantes',
            'matricula' => 'required|string|max:50|unique:estudiantes',
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string',
        ]);

        Estudiante::create($request->all());

        return redirect()
            ->route('admin.estudiantes.index')
            ->with('success', 'Estudiante registrado correctamente.');
    }

    /**
     * Formulario de edición
     */
    public function edit(Estudiante $estudiante)
    {
        return view('admin.estudiantes.edit', compact('estudiante'));
    }

    /**
     * Actualizar estudiante
     */
    public function update(Request $request, Estudiante $estudiante)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'cedula' => 'required|string|max:20|unique:estudiantes,cedula,' . $estudiante->id,
            'matricula' => 'required|string|max:50|unique:estudiantes,matricula,' . $estudiante->id,
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string',
        ]);

        $estudiante->update($request->all());

        return redirect()
            ->route('admin.estudiantes.index')
            ->with('success', 'Estudiante actualizado correctamente.');
    }

    /**
     * Eliminar estudiante
     */
    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();

        return redirect()
            ->route('admin.estudiantes.index')
            ->with('success', 'Estudiante eliminado correctamente.');
    }
}
