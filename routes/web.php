<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // USERS
    // Ruta para llamar del controlador de user Controller la funcion de altaUser()
    Route::get('/admin/altaUser', [App\Http\Controllers\Admin\userController::class, 'altaUser']
    )->name('admin.altaUser');

    // Funcion Store, validaciones y recogida de datos
    Route::post('/admin/store', [App\Http\Controllers\Admin\userController::class, 'store']
    )->name('admin.store');

    //Funcion listar
    Route::get('/admin/listUser', [App\Http\Controllers\Admin\userController::class, 'listUser']
    )->name('admin.listUser');

    // RESOURCES
    // Ruta para llamar del controlador de user Controller la funcion de altaUser()
    Route::get('/admin/altaResources', [App\Http\Controllers\Admin\resourcesController::class, 'altaResources']
    )->name('admin.altaResources');

    // Funcion Store, validaciones y recogida de datos
    Route::post('/admin/storeResources', [App\Http\Controllers\Admin\resourcesController::class, 'storeResources']
    )->name('admin.storeResources');

    //Funcion listar recursos
    Route::get('/admin/listResources', [App\Http\Controllers\Admin\resourcesController::class, 'listResources']
    )->name('admin.listResources');
});
