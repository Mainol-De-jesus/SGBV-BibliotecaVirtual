<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialPrestamoUser extends Model
{
    use HasFactory;

    protected $table = 'historial_prestamos_users';

    protected $fillable = [
        'prestamo_id',
        'user_id',
        'accion',
    ];

    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class);
    }

    public function user()
{
    return $this->belongsTo(User::class);
}

}
