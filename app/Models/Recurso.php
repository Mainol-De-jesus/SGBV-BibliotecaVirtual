<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recurso extends Model
{
    use HasFactory;

    protected $table = 'recursos';

    protected $fillable = [
        'titulo',
        'autor_id',
        'editorial_id',
        'tipo_recurso_id',
        'imagen',
        'audio',
        'descripcion',
        'cantidad',
    ];

    public function autor()
    {
        return $this->belongsTo(Autor::class);
    }

    public function editorial()
    {
        return $this->belongsTo(Editorial::class);
    }

    public function tipo()
    {
        return $this->belongsTo(TipoRecurso::class, 'tipo_recurso_id');
    }
}
