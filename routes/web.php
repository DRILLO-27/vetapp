<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\CitaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [\Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [\Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/register', [\Laravel\Fortify\Http\Controllers\RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [\Laravel\Fortify\Http\Controllers\RegisteredUserController::class, 'store'])->name('register.store');
});

Route::get('/', function () {
    return redirect('/login');
});


Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/doctores', [DoctorController::class, 'index'])->name('doctores.index');
    Route::get('/mascotas', [MascotaController::class, 'index'])->name('mascotas.index');
    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

    Route::middleware('role:admin|staff')->group(function () {
        
        Route::resource('mascotas', MascotaController::class)->except(['index']);
        Route::resource('doctores', DoctorController::class)->except(['index']);
        Route::resource('citas', CitaController::class)->except(['index']);
        
    });


    Route::middleware('role:client')->group(function () {
        Route::get('/mis-mascotas', [MascotaController::class, 'indexClient'])->name('client.mascotas');
        Route::get('/mis-citas', [CitaController::class, 'indexClient'])->name('client.citas');
    });


    Route::post('/logout', [\Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::class, 'destroy'])->name('logout');
});