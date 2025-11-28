<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialPrestamoGeneral extends Model
{
    use HasFactory;

    protected $table = 'historial_prestamos_generales';

    protected $fillable = [
        'prestamo_id',
        'detalle',
    ];

    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class);
    }
}

