<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class estudiante extends Model
{
    //
      use HasFactory;

    protected $fillable = [
        'nombre',
        'cedula',
        'matricula',
        'telefono',
        'direccion',
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }
}
