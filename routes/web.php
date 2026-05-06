<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinoController;
use App\Http\Controllers\Admin\HospedajeController;
use App\Http\Controllers\Admin\TransporteController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ViajeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ViajeDisponibleController;
use App\Http\Controllers\ViajePdfController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function (): void {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('logout', LogoutController::class)
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('home', HomeController::class)->name('home');
    Route::get('viajes/{viaje}/pdf', ViajePdfController::class)->name('viajes.pdf');
    Route::get('viajes/disponibles', [ViajeDisponibleController::class, 'index'])->name('viajes.disponibles');
    Route::post('viajes/{viaje}/tomar', [ViajeDisponibleController::class, 'store'])->name('viajes.take');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('users/import', [UserController::class, 'import'])->name('users.import');
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('destinos', DestinoController::class)->only(['index', 'show', 'create', 'store', 'edit', 'update']);
        Route::resource('transportes', TransporteController::class)->only(['index', 'show', 'create', 'store', 'edit', 'update']);
        Route::resource('hospedajes', HospedajeController::class)->only(['index', 'show', 'create', 'store', 'edit', 'update']);
        Route::resource('viajes', ViajeController::class)->only(['index', 'create', 'store']);
    });
