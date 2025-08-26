<?php
use App\Http\Controllers\PagosContribucionesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// ...existing code...
use App\Http\Controllers\PredioController;

Route::resource('predios', PredioController::class);




Route::resource('pagos_contribuciones', PagosContribucionesController::class);