<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('poke-index');
});

Route::get('/login', function () {
    return view('poke-correcto');
});
