<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Inmobiliario\areaController;
use App\Http\Controllers\Inmobiliario\articuloController;
use App\Http\Controllers\Inmobiliario\departamentoController;
use App\Http\Controllers\Inmobiliario\edificioController;
use App\Http\Controllers\Inmobiliario\empleadoController;
use App\Http\Controllers\Inmobiliario\encargoController;
use App\Http\Controllers\Inmobiliario\estadoController;
use App\Http\Controllers\Inmobiliario\fotoController;
use App\Http\Controllers\Inmobiliario\oficinaController;
use App\Http\Controllers\Inmobiliario\tipo_compraController;
use App\Http\Controllers\Inmobiliario\tipo_equipoController;
use App\Http\Controllers\Usuarios\UsersController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the Application bootstrap. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

//Invoca todas las rutas de auth
Auth::routes();


//Todas las rutas dentro del grupo están protegidas con el 'auth'
Route::group(['middleware' => ['auth']], function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::prefix('usuarios')->name('usuarios.')->group(function (){
        Route::resource('/registrados', UsersController::class, ['except' =>['show','create', 'store']]);

    });

    Route::prefix('inmobiliario')->name('inmobiliario.')->group(function (){
        Route::view('/', 'inmobiliario.index')->name('');

        Route::resource('/area', areaController::class);
        Route::resource('/articulo', articuloController::class);
        Route::resource('/departamento', departamentoController::class);
        Route::resource('/edificio', edificioController::class);
        Route::resource('/empleado', empleadoController::class);
        Route::resource('/encargo', encargoController::class);
        Route::resource('/estado', estadoController::class);
        Route::resource('/foto', fotoController::class);
        Route::resource('/oficina', oficinaController::class);
        Route::resource('/tipo_compra', tipo_compraController::class);
        Route::resource('/tipo_equipo', tipo_equipoController::class);
    });
});

