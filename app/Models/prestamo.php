<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
   use HasFactory;

    protected $table = 'prestamos';

    protected $fillable = [
        'user_id',
        'recurso_id',
        'estudiante_id',
        'docente_id',
        'fecha_inicio',
        'fecha_fin',
        'estado',
    ];

    // Usuario del sistema que registró el préstamo
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Recurso prestado
    public function recurso()
    {
        return $this->belongsTo(Recurso::class);
    }

    // ESTUDIANTE que recibe el préstamo
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    // DOCENTE que recibe el préstamo
    public function docente()
    {
        return $this->belongsTo(Docente::class);
    }

    // Historial general (si lo usas)
    public function historialGeneral()
    {
        return $this->hasMany(HistorialPrestamoGeneral::class, 'prestamo_id');
    }

    // Historial de usuarios (si lo usas)
    public function historialUsuarios()
    {
        return $this->hasMany(HistorialPrestamoUser::class, 'prestamo_id');
    }


}

