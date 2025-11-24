<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\CitaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // SOLO ADMIN
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

    // ADMIN + STAFF
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('mascotas', MascotaController::class);
        Route::resource('doctores', DoctorController::class);
        Route::resource('citas', CitaController::class);
    });

    // SOLO CLIENT
    Route::middleware('role:client')->group(function () {
        Route::get('/mis-mascotas', [MascotaController::class, 'indexClient'])->name('client.mascotas');
        Route::get('/mis-citas', [CitaController::class, 'indexClient'])->name('client.citas');
    });
});

