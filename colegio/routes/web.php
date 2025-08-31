<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\suma_de_notas;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/notas', [suma_de_notas::class, 'formulario']);


Route::post('/notas', [suma_de_notas::class, 'respuesta']);

