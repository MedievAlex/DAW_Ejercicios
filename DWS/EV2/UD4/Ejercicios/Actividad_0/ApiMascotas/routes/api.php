<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\MascotaController;

// Primeras rutas de prueba
Route::get('/bienvenida', function () {
    return 'Bienvenidos a la API de mascotas.';
});

Route::get('/informacion', function () {
    return 'API desarrollada con Laravel 12.';
});

// MASCOTAS
Route::get('/mascotas', [MascotaController::class, 'index']); // GET http://localhost:8000/api/mascotas

Route::get('/mascota/{id}', [MascotaController::class, 'show']); // GET http://localhost:8000/api/mascota/4

Route::post('/mascota', [MascotaController::class, 'store']); // POST http://localhost:8000/api/mascota

Route::put('/mascota/{id}', [MascotaController::class, 'update']); // PUT http://localhost:8000/api/mascota/5

Route::delete('/mascota/{id}', [MascotaController::class, 'destroy']); // DELETE http://localhost:8000/api/mascota/4

/*
Route::get('/mascota', function () {
    return response()->json([
        'nombre' => 'Luna',
        'especie' => 'Perro',
        'edad' => 3
    ]);
});

Route::get('/mascotas', function () {
    return response()->json([
        [
            'id' => 1,
            'nombre' => 'Luna',
            'especie' => 'Perro',
            'edad' => 3
        ],
        [
            'id' => 2,
            'nombre' => 'Michi',
            'especie' => 'Gato',
            'edad' => 5
        ],
        [
            'id' => 3,
            'nombre' => 'Nala',
            'especie' => 'Conejo',
            'edad' => 2
        ]
    ]);
});

Route::get('/mascota/{id}', function ($id) {
    return response()->json([
        'mensaje' => 'Has solicitado una mascota.',
        'id' => $id
    ]);
});
*/

// PROPIETARIOS
/*Route::get('/propietarios', [PropietarioController::class, 'index']);

Route::get('/propietario/{id}', [PropietarioController::class, 'show']);

Route::post('/propietario', [PropietarioController::class, 'store']);

Route::put('/propietario/{id}', [PropietarioController::class, 'update']);

Route::delete('/propietario/{id}', [PropietarioController::class, 'destroy']);
*/
/*
Route::get('/propietario', function () {
    return response()->json([
        'id' => 1,
        'nombre' => 'Ana',
        'apellidos' => 'García',
        'email' => 'GarcíaAna@gmail.com'
    ]);
});

Route::get('/propietarios', function () {
    return response()->json([
        [
            'id' => 1,
            'nombre' => 'Ana',
            'apellidos' => 'García',
            'email' => 'GarcíaAna@gmail.com'
        ],
        [
            'id' => 2,
            'nombre' => 'Maria',
            'apellidos' => 'Perez',
            'email' => 'PerezMaria@gmail.com'
        ],
        [
            'id' => 3,
            'nombre' => 'Juan',
            'apellidos' => 'Marcos',
            'email' => 'MarcosJuan@gmail.com'
        ]
    ]);
});

Route::get('/propietario/{id}', function ($id) {
    return response()->json([
        'mensaje' => 'Has solicitado un propietario',
        'id' => $id
    ]);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
*/