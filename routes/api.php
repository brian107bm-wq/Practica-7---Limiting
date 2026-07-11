<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PasswordController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// routes/api.php
Route::middleware('throttle:api')->group(function () {
    Route::apiResource('productos', ProductoController::class);
});
 
// Endpoint de recuperación de contraseña: muy restrictivo
Route::middleware('throttle:sensible')
    ->post('/password/reset', [PasswordController::class, 'reset']);