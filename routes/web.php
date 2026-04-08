<?php

use App\Http\Controllers\admin\resourcesController;
use App\Http\Controllers\admin\userController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Admin Routes
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // USERS
        Route::get('/altaUser', [userController::class, 'altaUser'])->name('altaUser');
        Route::post('/store', [userController::class, 'store'])->name('store');
        Route::get('/listUser', [userController::class, 'listUser'])->name('listUser');
        Route::get('/editUser/{user}', [userController::class, 'edit'])->name('editUser');
        Route::delete('/deleteUser/{user}', [userController::class, 'destroy'])->name('destroy');
        Route::put('/updateUser/{id}', [userController::class, 'update'])->name('updateUser');

        // RESOURCES
        Route::get('/altaResources', [resourcesController::class, 'altaResources'])->name('altaResources');
        Route::get('/editResource/{resource}', [resourcesController::class, 'editResource'])->name('editResource');
        Route::delete('/resources/{resource}', [resourcesController::class, 'destroy'])->name('resources.destroy');
        Route::post('/storeResources', [resourcesController::class, 'storeResources'])->name('storeResources');
        Route::get('/listResources', [resourcesController::class, 'listResources'])->name('listResources');
        Route::put('/updateResource/{id}', [resourcesController::class, 'update'])->name('updateResource');
    });
});
