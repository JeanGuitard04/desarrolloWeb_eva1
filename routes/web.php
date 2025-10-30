<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas web para la aplicación. Estas rutas son
| cargadas por el RouteServiceProvider dentro del grupo "web" middleware.
| Puedes agregar aquí las rutas para la gestión de proyectos.
|
*/

// Rutas RESTful para el CRUD de proyectos
Route::resource('proyectos', ProyectoController::class);

// Ruta principal que muestra la vista de bienvenida
Route::get('/', function () {
    return view('welcome');
});