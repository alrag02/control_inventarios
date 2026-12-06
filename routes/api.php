<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the Application bootstrap. Enjoy building your API!
|
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Route::apiResource('area', App\Http\Controllers\Inmobiliario\areaController::class);

//Route::apiResource('articulo', App\Http\Controllers\Inmobiliario\articuloController::class);

//Route::apiResource('departamento', App\Http\Controllers\Inmobiliario\departamentoController::class);
