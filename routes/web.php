<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CommunityMapController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlertController;
use Illuminate\Support\Facades\Route;

// Página principal de AlertaCívica
Route::view('/', 'home')->name('home');

// Panel del usuario autenticado
Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Perfil del usuario
Route::middleware('auth')->group(function () {
    Route::get('/mapa-reportes', CommunityMapController::class)->name('reportes.mapa');

    Route::get('/solicitudes', [AlertController::class, 'index'])->name('solicitudes.index');
    Route::get('/solicitudes/crear', [AlertController::class, 'create'])->name('solicitudes.create');
    Route::post('/solicitudes', [AlertController::class, 'store'])->name('solicitudes.store');
    Route::get('/solicitudes/{alert}', [AlertController::class, 'show'])
        ->whereNumber('alert')
        ->name('solicitudes.show');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';