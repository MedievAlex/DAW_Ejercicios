<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mascota;

class MascotaController extends Controller
{
    // Consultar todas las mascotas
    public function index()
    {
        $mascotas = Mascota::all();
        return response()->json($mascotas, 200);
    }

    // Consultar una mascota concreta
    public function show($id)
    {
        $mascota = Mascota::find($id);
        if ($mascota == null) {
            return response()->json([
                'mensaje' => 'Mascota no encontrada'
            ], 404);
        }
        return response()->json($mascota, 200);
    }
}
