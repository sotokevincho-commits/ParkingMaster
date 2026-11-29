<?php

use App\Http\Controllers\ParkingController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::redirect('/', '/dashboard')->name('home');

Route::get('/dashboard', [ParkingController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // Módulo Parking Master
    Route::get('/parking', [ParkingController::class, 'index'])->name('parking.dashboard');
    Route::post('/movimientos', [ParkingController::class, 'store'])->name('movimientos.store');
    Route::post('/movimientos/{idMovimiento}/checkout', [ParkingController::class, 'checkout'])->name('movimientos.checkout');
    Route::put('/movimientos/{idMovimiento}', [ParkingController::class, 'update'])->name('movimientos.update');
    Route::delete('/movimientos/{idMovimiento}', [ParkingController::class, 'destroy'])->name('movimientos.destroy');
    // Vistas adicionales de Figma - Parking Master
    Route::get('/espacios', [ParkingController::class, 'espacios'])->name('parking.espacios');
    Route::post('/espacios', [ParkingController::class, 'storeEspacio'])->name('parking.espacios.store');
    Route::patch('/espacios/{numero}/estado', [ParkingController::class, 'cambiarEstadoEspacio'])->name('parking.espacios.estado');

    Route::get('/entradas', [ParkingController::class, 'entradas'])->name('parking.entradas');
    Route::get('/salidas', [ParkingController::class, 'salidas'])->name('parking.salidas');

    Route::get('/reservas', [ParkingController::class, 'reservas'])->name('parking.reservas');
    Route::post('/reservas', [ParkingController::class, 'storeReserva'])->name('parking.reservas.store');
    Route::patch('/reservas/{id}/estado', [ParkingController::class, 'updateReservaEstado'])->name('parking.reservas.estado');

    Route::get('/historial', [ParkingController::class, 'historial'])->name('parking.historial');

    Route::get('/configuracion', [ParkingController::class, 'configuracion'])->name('parking.configuracion');
    Route::put('/configuracion/tarifas/{id}', [ParkingController::class, 'updateTarifa'])->name('parking.tarifas.update');

    // Rutas de perfil de usuario (starter kit)
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';