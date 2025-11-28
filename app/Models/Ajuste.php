<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ajuste extends Model
{
    //
        // 
    // 1. Especificar la tabla
    // Esta línea es opcional si sigues la convención de nombres (Modelo singular = Tabla plural), 
    // pero se incluye para claridad.
    protected $table = 'ajustes';

    // 2. Definir campos asignables masivamente (Mass Assignment)
    // Es crucial incluir todos los campos que permitirás insertar o actualizar 
    // usando métodos como create() o fill().
    protected $fillable = [
        'Nombre',
        'descripcion',
        'direccion',
        'telefonos',
        'email',
        'divisa',
        'pagina_web',
        'logo',
        'imagen_login',
    ];
}
