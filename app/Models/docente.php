<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class docente extends Model
{
    //
     use HasFactory;

    protected $fillable = [
        'nombre',
        'cedula',
        'codigo_maestro',
        'telefono',
        'direccion',
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }

}
