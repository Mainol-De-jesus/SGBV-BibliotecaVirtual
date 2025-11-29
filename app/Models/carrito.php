<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class carrito extends Model
{
    //
     protected $fillable = ['user_id', 'recurso_id'];

    public function recurso()
    {
        return $this->belongsTo(Recurso::class);
    }
}
