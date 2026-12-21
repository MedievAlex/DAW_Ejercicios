<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    // Campos que se pueden asignar de forma masiva
    protected $fillable = [
        'nombre',
        'especie',
        'raza',
        'edad'
    ];
}
