<?php

use App\Http\Controllers\admin\resourcesController;
use App\Http\Controllers\admin\userController;
use App\Http\Controllers\Api\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth('web')->check()) {
        if (auth('web')->user()->role === 'admin') {
            return redirect('/admin/dashboard');
        }
        return redirect('/dashboard');
    }
    return view('welcome');
});

Route::middleware([
    'auth',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Rutas para la App de Reservas (React)
    Route::prefix('api')->group(function () {
        Route::get('/user', function (\Illuminate\Http\Request $request) {
            return $request->user();
        });
        Route::get('/resources', [BookingController::class, 'getResources']);
        Route::get('/bookings', [BookingController::class, 'getBookings']);
        Route::post('/bookings', [BookingController::class, 'store']);
    });

    Route::post('/set-locale', function (\Illuminate\Http\Request $request) {
        $locale = $request->input('locale');
        if (in_array($locale, ['en', 'es'])) {
            session(['locale' => $locale]);
        }
        return response()->json(['success' => true]);
    })->name('set-locale');

    // Nueva ruta para el cambio de idioma desde AdminLTE
    Route::get('/lang/{locale}', function ($locale) {
        if (in_array($locale, ['en', 'es'])) {
            session(['locale' => $locale]);
        }
        return redirect()->back();
    });
});

Route::middleware([
    'auth',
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

   // BOOKINGS
   Route::get('/admin/listBookings', [App\Http\Controllers\admin\BookingController::class, 'listBookings'])->name('admin.listBookings');
   Route::get('/admin/altaBooking', [App\Http\Controllers\admin\BookingController::class, 'altaBooking'])->name('admin.altaBooking');
   Route::post('/admin/storeBooking', [App\Http\Controllers\admin\BookingController::class, 'store'])->name('admin.storeBooking');
   Route::get('/admin/editBooking/{booking}', [App\Http\Controllers\admin\BookingController::class, 'edit'])->name('admin.editBooking');
   Route::put('/admin/updateBooking/{id}', [App\Http\Controllers\admin\BookingController::class, 'update'])->name('admin.updateBooking');
   Route::delete('/admin/deleteBooking/{booking}', [App\Http\Controllers\admin\BookingController::class, 'destroy'])->name('admin.destroyBooking');

});

// RUTA TEMPORAL PARA MIGRACIONES EN VERCEL
Route::get('/deploy/migrate', function () {
    if (env('APP_ENV') !== 'production') {
        return "Esta ruta solo funciona en producción.";
    }

    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return "Migraciones ejecutadas con éxito:<br><pre>" . \Illuminate\Support\Facades\Artisan::output() . "</pre>";
    } catch (\Exception $e) {
        return "Error al ejecutar las migraciones: " . $e->getMessage();
    }
});
