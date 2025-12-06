<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Estudiante;
use App\Models\Docente;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;


class RegisterController extends Controller
{
    /**
     * Mostrar formulario de registro.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Registrar usuario.
     */
    public function register(Request $request)
    {
        // VALIDACIÓN FLEXIBLE SEGÚN TIPO DE USUARIO
        $validator = Validator::make($request->all(), [
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|max:255|unique:users,email',
            'password'        => 'required|string|min:6|confirmed',
            'tipo_usuario'    => 'required|in:estudiante,docente',

            // Estudiante
            'cedula'          => 'nullable|string|max:20|required_if:tipo_usuario,estudiante',
            'matricula'       => 'nullable|string|max:20|required_if:tipo_usuario,estudiante',

            // Docente
            'codigo_maestro'  => 'nullable|string|max:20|required_if:tipo_usuario,docente',

        ], [
            'tipo_usuario.required'       => 'Debe seleccionar un tipo de usuario.',
            'cedula.required_if'          => 'Debe ingresar la cédula del estudiante.',
            'matricula.required_if'       => 'Debe ingresar la matrícula del estudiante.',
            'codigo_maestro.required_if'  => 'Debe ingresar el código del docente.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }


        // --------------------------------------------
        //  PROCESAR SEGÚN TIPO DE USUARIO
        // --------------------------------------------

        $estudianteId = null;
        $docenteId = null;

        /**
         * 👉 SI ES ESTUDIANTE
         */
        if ($request->tipo_usuario === 'estudiante') {

            $estudiante = Estudiante::where('cedula', $request->cedula)
                ->where('matricula', $request->matricula)
                ->first();

            if (!$estudiante) {
                throw ValidationException::withMessages([
                    'cedula' => 'Los datos no coinciden con ningún estudiante registrado.',
                ]);
            }

            $estudianteId = $estudiante->id;
        }

        /**
         * 👉 SI ES DOCENTE
         */
        if ($request->tipo_usuario === 'docente') {

            $docente = Docente::where('codigo_maestro', $request->codigo_maestro)->first();

            if (!$docente) {
                throw ValidationException::withMessages([
                    'codigo_maestro' => 'El código de maestro no existe.',
                ]);
            }

            $docenteId = $docente->id;
        }

       // --------------------------------------------
//       CREAR USUARIO
// --------------------------------------------

$user = User::create([
    'name'          => $request->name,
    'email'         => $request->email,
    'password'      => Hash::make($request->password),
    'tipo_usuario'  => $request->tipo_usuario,
    'estudiante_id' => $estudianteId,
    'docente_id'    => $docenteId,
    'remember_token' => Str::random(60),
]);

// -------------------------------------------------
// ASIGNAR ROL AUTOMÁTICO SEGÚN TIPO DE USUARIO
// -------------------------------------------------
if ($request->tipo_usuario === 'estudiante') {
    $user->assignRole('Estudiante');
}

if ($request->tipo_usuario === 'docente') {
    $user->assignRole('Docente');
}

// Autenticación automática
auth()->login($user);

return redirect()->route('home')->with('success', 'Registro completado correctamente.');

    }
}
