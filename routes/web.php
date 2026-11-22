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

    // Rutas de perfil de usuario (starter kit)
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';