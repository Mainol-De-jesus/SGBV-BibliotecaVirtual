<?php

namespace App\Http\Controllers;

use App\Models\Editorial;
use Illuminate\Http\Request;

class EditorialController extends Controller
{
    public function index()
    {
        $editoriales = Editorial::paginate(10);
        return view('admin.editoriales.index', compact('editoriales'));
    }

    public function create()
    {
        return view('admin.editoriales.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'pais' => 'nullable|string|max:255',
        ]);

        Editorial::create($request->all());

        return redirect()->route('admin.editoriales.index')
            ->with('success', 'Editorial creada correctamente.');
    }

    public function edit(Editorial $editorial)
    {
        return view('admin.editoriales.edit', compact('editorial'));
    }

    public function update(Request $request, Editorial $editorial)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'pais' => 'nullable|string|max:255',
        ]);

        $editorial->update($request->all());

        return redirect()->route('admin.editoriales.index')
            ->with('success', 'Editorial actualizada.');
    }

    public function destroy(Editorial $editorial)
    {
        $editorial->delete();
        return redirect()->route('admin.editoriales.index')
            ->with('success', 'Editorial eliminada.');
    }

    public function show(Editorial $editorial)
        {
            return view('admin.editoriales.show', compact('editorial'));
        }

}
