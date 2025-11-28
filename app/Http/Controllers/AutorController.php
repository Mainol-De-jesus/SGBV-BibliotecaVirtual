<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function index()
    {
        $autores = Autor::paginate(10);
        return view('admin.autores.index', compact('autores'));
    }

    public function create()
    {
        return view('admin.autores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nacionalidad' => 'nullable|string|max:255',
        ]);

        Autor::create($request->all());

        return redirect()->route('admin.autores.index')
            ->with('success', 'Autor creado correctamente.');
    }
        public function edit(Autor $autore)
        {
            return view('admin.autores.edit', compact('autore'));
        }


    public function update(Request $request, Autor $autor)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nacionalidad' => 'nullable|string|max:255',
        ]);

        $autor->update($request->all());

        return redirect()->route('admin.autores.index')
            ->with('success', 'Autor actualizado correctamente.');
    }

        public function destroy(Autor $autore)
        {
            $autore->delete();

            return redirect()->route('admin.autores.index')
                ->with('success', 'Autor eliminado.');
        }



    public function show(Autor $autore)
        {
            return view('admin.autores.show', compact('autore'));
        }

}
