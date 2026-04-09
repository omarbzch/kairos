<?php

use App\Http\Controllers\admin\resourcesController;
use App\Http\Controllers\admin\userController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        // Si no es admin, mostrar la página principal o redirigir a una vista de usuario
        return view('welcome');
    }
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'admin'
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

   //Ruta del panel de edición de los usuarios.
   Route::get('/admin/editUser/{user}', [userController::class, 'edit'])->name('admin.editUser');

   //Ruta para eliminar un usuario.
   Route::delete('/admin/deleteUser/{user}', [userController::class, 'destroy'])->name('admin.destroy');

   //Ruta para actualizar un usuario.
   Route::put('/admin/updateUser/{id}', [userController::class, 'update'])->name('admin.updateUser');

   // RESOURCES
   // Ruta para llamar del controlador de user Controller la funcion de altaUser()
   Route::get('/admin/altaResources', [App\Http\Controllers\Admin\resourcesController::class, 'altaResources']
   )->name('admin.altaResources');

   Route::get('/admin/editResource/{resource}', [resourcesController::class, 'editResource'])->name('admin.editResource');

   Route::delete('/admin/resources/{resource}', [resourcesController::class, 'destroy'])->name('resources.destroy');

   // Funcion Store, validaciones y recogida de datos
   Route::post('/admin/storeResources', [App\Http\Controllers\Admin\resourcesController::class, 'storeResources']
   )->name('admin.storeResources');

   //Funcion listar recursos
   Route::get('/admin/listResources', [App\Http\Controllers\Admin\resourcesController::class, 'listResources']
   )->name('admin.listResources');

   Route::put('/admin/updateResource/{id}', [resourcesController::class, 'update'])->name('admin.updateResource');

});
