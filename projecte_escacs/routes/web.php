<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CampionatController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/info', function () {
    return view('info');
})->name('info');

Route::get('/', function () {
    return redirect()->route('dashboard');
})->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users Management (Gestor only)
    Route::middleware(['can:is-gestor'])->group(function () {
        Route::get('/users/pdf', [UserController::class, 'exportPdf'])->name('users.pdf');
        Route::resource('users', UserController::class);
    });

    // Campionats Management
    Route::get('/campionats/{campionat}/pdf', [CampionatController::class, 'exportPdf'])->name('campionats.pdf');
    Route::resource('campionats', CampionatController::class);

    // Profile (Standard Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
