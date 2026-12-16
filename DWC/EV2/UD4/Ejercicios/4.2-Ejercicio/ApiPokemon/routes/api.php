<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Cookie;

const USERS = [
    [
        'username' => 'misty',
        'password' => 'water123',
        'name' => 'Misty',
        'favoritePokemon' => ['Starmie', 'Psyduck', 'Gyarados'],
    ],
    [
        'username' => 'brock',
        'password' => 'rock123',
        'name' => 'Brock',
        'favoritePokemon' => ['Onix', 'Geodude', 'Vulpix'],
    ],
    [
        'username' => 'ash',
        'password' => 'pikachu123',
        'name' => 'Ash Ketchum',
        'favoritePokemon' => ['Pikachu', 'Charizard', 'Greninja'],
    ],
];

Route::get('/session', function (Request $request) {
    $sessionId = $request->cookie('sessionId');
    $user = $sessionId ? Cache::get("mock_session:$sessionId") : null;

    if (!$user) {
        return response()->json(['error' => 'No autenticado'], 401);
    }

    return response()->json([
        'message' => 'Sesión válida',
        'user' => $user,
    ]);
});

Route::post('/login', function (Request $request) {
    $rawBody = $request->getContent();
    $body = $rawBody === '' ? [] : json_decode($rawBody, true);

    if ($rawBody !== '' && json_last_error() !== JSON_ERROR_NONE) {
        return response()->json(['error' => 'JSON inválido'], 400);
    }

    $username = $body['username'] ?? null;
    $password = $body['password'] ?? null;

    if (!$username || !$password) {
        return response()->json(['error' => 'Faltan credenciales'], 400);
    }

    $matchedUser = collect(USERS)->first(function ($user) use ($username, $password) {
        return $user['username'] === $username && $user['password'] === $password;
    });

    if (!$matchedUser) {
        return response()->json(['error' => 'Usuario o contraseña incorrectos'], 401);
    }

    $sessionId = (string) \Illuminate\Support\Str::uuid();
    $safeUser = [
        'username' => $matchedUser['username'],
        'name' => $matchedUser['name'],
        'favoritePokemon' => $matchedUser['favoritePokemon'],
    ];

    Cache::put("mock_session:$sessionId", $safeUser, now()->addSeconds(20));

    $cookie = new Cookie(
        'sessionId',
        $sessionId,
        time() + 20,
        '/',
        null,
        false,
        true,
        false,
        'lax'
    );

    return response()->json([
        'message' => 'Login correcto',
        'user' => $safeUser,
    ])->withCookie($cookie);
});

// Equivalente a: { log: "Servidor en marcha" } para cualquier otra ruta
Route::any('/{any}', fn () => response()->json(['log' => 'Servidor en marcha']))
    ->where('any', '.*');