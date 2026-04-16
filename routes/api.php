<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rutas de API movidas a routes/web.php para compartir sesión y evitar problemas de autenticación
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
