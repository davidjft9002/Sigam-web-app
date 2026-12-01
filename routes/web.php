<?php

use App\Http\Controllers\ActividadController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrdenProduccionController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    Route::resource('materiales', MaterialController::class)
        ->parameters(['materiales' => 'material'])
        ->except(['show']);

    Route::resource('clientes', ClienteController::class)->except(['show']);

    Route::resource('categorias', CategoriaController::class)
        ->parameters(['categorias' => 'categoria'])
        ->except(['show']);

    Route::resource('movimientos', MovimientoController::class)
        ->parameters(['movimientos' => 'movimiento'])
        ->except(['show']);

    Route::resource('ordenes', OrdenProduccionController::class)
        ->parameters(['ordenes' => 'orden'])
        ->except(['show']);

    Route::resource('actividades', ActividadController::class)
        ->parameters(['actividades' => 'actividad'])
        ->except(['show']);
});

require __DIR__.'/auth.php';