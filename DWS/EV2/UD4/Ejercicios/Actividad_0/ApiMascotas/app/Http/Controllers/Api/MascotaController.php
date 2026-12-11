<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    // Consultar todas las mascotas
    public function index()
    {
        $mascotas = Mascota::all();
        return response()->json($mascotas, 200);
    }

    // Consultar una mascota concreta
    public function show(int $id)
    {
        $mascota = Mascota::find($id);
        if ($mascota == null) {
            return response()->json([
                'mensaje' => 'Mascota no encontrada'
            ], 404);
        }
        return response()->json($mascota, 200);
    }

    // Registrar una nueva mascota
    public function store(Request $request)
    {
        // Validar los datos recibidos
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'especie' => 'required|in:Perro,Gato,Conejo,Otro',
            'raza' => 'nullable|string|max:100',
            'edad' => 'required|integer|min:0|max:100'
        ]);

        // Crear la mascota con los datos validados
        $mascota = Mascota::create($datos);
        return response()->json([
            'mensaje' => 'Mascota registrada correctamente',
            'mascota' => $mascota
        ], 201);
    }

    // Modificar una mascota
    public function update(Request $request, $id)
    {
        $mascota = Mascota::find($id);
        if ($mascota == null) {
            return response()->json([
                'mensaje' => 'Mascota no encontrada'
            ], 404);
        }

        // Validar los datos recibidos
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'especie' => 'required|in:Perro,Gato,Conejo,Otro',
            'raza' => 'nullable|string|max:100',
            'edad' => 'required|integer|min:0|max:100'
        ]);

        $mascota->update($datos);
        return response()->json([
            'mensaje' => 'Mascota modificada correctamente',
            'mascota' => $mascota
        ], 200);
    }

    // Eliminar una mascota
    public function destroy(int $id)
    {
        $mascota = Mascota::find($id);
        if ($mascota == null) {
            return response()->json([
                'mensaje' => 'Mascota no encontrada'
            ], 404);
        }

        $mascota->delete();
        return response()->json([
            'mensaje' => 'Mascota eliminada correctamente'
        ], 200);
    }
}
