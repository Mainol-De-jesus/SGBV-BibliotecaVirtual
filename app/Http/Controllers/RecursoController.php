<?php

namespace App\Http\Controllers;

use App\Models\Recurso;
use App\Models\Autor;
use App\Models\Editorial;
use App\Models\TipoRecurso;
use Illuminate\Http\Request;

class RecursoController extends Controller
{
    public function index()
    {
        $recursos = Recurso::with(['autor', 'editorial', 'tipo'])
            ->paginate(10);

        return view('admin.recursos.index', compact('recursos'));
    }

    public function create()
    {
        return view('admin.recursos.create', [
            'autores' => Autor::all(),
            'editoriales' => Editorial::all(),
            'tipos' => TipoRecurso::all(),
        ]);
    }

    public function store(Request $request)
    {
          $request->validate([
        'titulo' => 'required|string|max:255',
        'autor_id' => 'required|exists:autores,id',
        'editorial_id' => 'required|exists:editoriales,id',
        'tipo_recurso_id' => 'required|exists:tipos_recursos,id',
        'cantidad' => 'required|integer|min:1',
        'descripcion' => 'nullable|string',
        'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'audio' => 'nullable|mimes:mp3,wav,ogg|max:10000'
    ]);

    $recurso = new Recurso();
    $recurso->titulo = $request->titulo;
    $recurso->autor_id = $request->autor_id;
    $recurso->editorial_id = $request->editorial_id;
    $recurso->tipo_recurso_id = $request->tipo_recurso_id;
    $recurso->cantidad = $request->cantidad;
    $recurso->descripcion = $request->descripcion;

    // ---- GUARDAR IMAGEN ----
    if ($request->hasFile('imagen')) {
        $imagenName = time() . '_img_' . $request->imagen->getClientOriginalName();
        $request->imagen->move(public_path('uploads/recursos'), $imagenName);
        $recurso->imagen = $imagenName;
    }

    // ---- GUARDAR AUDIO ----
    if ($request->hasFile('audio')) {
        $audioName = time() . '_audio_' . $request->audio->getClientOriginalName();
        $request->audio->move(public_path('uploads/recursos'), $audioName);
        $recurso->audio = $audioName;
    }

    $recurso->save();

    return redirect()->route('admin.recursos.index')
        ->with('success', 'Recurso creado correctamente.');
    }

    public function edit(Recurso $recurso)
    {
        return view('admin.recursos.edit', [
            'recurso' => $recurso,
            'autores' => Autor::all(),
            'editoriales' => Editorial::all(),
            'tipos' => TipoRecurso::all(),
        ]);
    }

    public function update(Request $request, Recurso $recurso)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor_id' => 'required',
            'editorial_id' => 'required',
            'tipo_recurso_id' => 'required',
            'descripcion' => 'nullable|string',
            'cantidad' => 'required|integer|min:1',
            'imagen' => 'nullable|image|max:2048',
            'audio' => 'nullable|mimes:mp3,wav,ogg|max:10000',
        ]);

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->imagen->store('recursos/img', 'public');
        }

        if ($request->hasFile('audio')) {
            $data['audio'] = $request->audio->store('recursos/audio', 'public');
        }

        $recurso->update($data);

        return redirect()->route('admin.recursos.index')
            ->with('success', 'Recurso actualizado.');
    }

    public function destroy(Recurso $recurso)
    {
        $recurso->delete();

        return redirect()->route('admin.recursos.index')
            ->with('success', 'Recurso eliminado.');
    }

     public function show(Recurso $recurso)
        {
            return view('admin.recursos.show', compact('recurso'));
        }
}
