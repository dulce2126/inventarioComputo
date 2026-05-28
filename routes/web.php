<?php

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\MantenimientoController;
use App\Http\Controllers\UbicacionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('ubicaciones.index');
});

Route::resource('ubicaciones', UbicacionController::class)
    ->parameters(['ubicaciones' => 'ubicacion']);

Route::resource('equipos', EquipoController::class);
Route::resource('mantenimientos', MantenimientoController::class);
