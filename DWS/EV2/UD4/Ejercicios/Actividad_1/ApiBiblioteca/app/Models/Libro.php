<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    // Campos que se pueden asignar de forma masiva
    protected $fillable = [
        'id',
        'titulo',
        'autor',
        'genero',
        'aino_publicacion',
        'isbn',
        'disponible',
        'created_at',
        'update_at'
    ];
}
