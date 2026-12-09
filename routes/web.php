<?php

use App\Http\Controllers\AlojamientoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\IcalController;
use App\Http\Controllers\CalendarioController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('alojamientos', AlojamientoController::class)->except(['show']);
    Route::resource('reservas', ReservaController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::post('alojamientos/{alojamiento}/importar-ical', [IcalController::class, 'importar'])->name('alojamientos.importar');
    Route::get('alojamientos/{alojamiento}/calendarios', [CalendarioController::class, 'index'])->name('alojamientos.calendarios.index');
    Route::post('alojamientos/{alojamiento}/calendarios', [CalendarioController::class, 'store'])->name('alojamientos.calendarios.store');
    Route::delete('calendarios/{calendario}', [CalendarioController::class, 'destroy'])->name('calendarios.destroy');
});

require __DIR__.'/auth.php';
