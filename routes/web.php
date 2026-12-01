<?php

use App\Http\Controllers\ActividadController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrdenProduccionController;
use App\Http\Controllers\ReporteController;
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

    Route::get('reportes/stock-minimo', [ReporteController::class, 'stockMinimo'])->name('reportes.stock');
    Route::get('reportes/ventas-por-categoria', [ReporteController::class, 'ventasPorCategoria'])->name('reportes.ventas');
    Route::get('reportes/carga-por-operario', [ReporteController::class, 'cargaPorOperario'])->name('reportes.operarios');
});

require __DIR__.'/auth.php';