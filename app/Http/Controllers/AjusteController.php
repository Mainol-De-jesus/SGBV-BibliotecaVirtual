<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AjusteController extends Controller
{
     /**
     * Mostrar formulario de ajustes
     */
    public function index()
    {
        // Obtener el registro único o crear uno vacío temporal
        $ajustes = Ajuste::first() ?? new Ajuste();

        return view('admin.ajustes.index', compact('ajustes'));
    }

    /**
     * Actualizar ajustes generales
     */
    public function update(Request $request)
    {
        // Se valida la información
        $request->validate([
            'Nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'direccion' => 'required|string',
            'telefonos' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'divisa' => 'required|string|max:20',
            'pagina_web' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'imagen_login' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:4096',
        ]);

        // Buscar o crear registro
        $ajustes = Ajuste::first();
        if (!$ajustes) {
            $ajustes = new Ajuste();
        }

        // Asignación de datos
        $ajustes->Nombre = $request->Nombre;
        $ajustes->descripcion = $request->descripcion;
        $ajustes->direccion = $request->direccion;
        $ajustes->telefonos = $request->telefonos;
        $ajustes->email = $request->email;
        $ajustes->divisa = $request->divisa;
        $ajustes->pagina_web = $request->pagina_web;

        // ==============================
        // SUBIR LOGO
        // ==============================
        if ($request->hasFile('logo')) {

            // eliminar archivo anterior si existe
            if ($ajustes->logo && File::exists(public_path('uploads/ajustes/'.$ajustes->logo))) {
                File::delete(public_path('uploads/ajustes/'.$ajustes->logo));
            }

            $file = $request->file('logo');
            $logoName = time().'_logo.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/ajustes'), $logoName);

            $ajustes->logo = $logoName;
        }

        // ==============================
        // SUBIR IMAGEN LOGIN
        // ==============================
        if ($request->hasFile('imagen_login')) {

            // eliminar archivo anterior si existe
            if ($ajustes->imagen_login && File::exists(public_path('uploads/ajustes/'.$ajustes->imagen_login))) {
                File::delete(public_path('uploads/ajustes/'.$ajustes->imagen_login));
            }

            $file = $request->file('imagen_login');
            $loginName = time().'_login.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/ajustes'), $loginName);

            $ajustes->imagen_login = $loginName;
        }

        // Guardar cambios
        $ajustes->save();

        return back()->with('success', 'Los ajustes fueron actualizados correctamente.');
    }
}
