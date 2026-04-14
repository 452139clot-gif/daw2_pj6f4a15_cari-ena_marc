<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GestorController;
use App\Http\Controllers\ConsultorController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('inici');
});

Route::get('/iniciSesio', function () {
    return view('iniciSesio');
})->name('login');

Route::post('/iniciasesio', function (Request $request) {
    $request->validate([
        'identificacio' => ['required'],
        'contrasenya' => ['required'],
    ]);

    // Use identificacio as email for authentication
    $credentials = [
        'email' => $request->identificacio,
        'password' => $request->contrasenya,
    ];

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();
        if (strtolower($user->role) === 'gestor') {
            return redirect()->route('gestor');
        } elseif (strtolower($user->role) === 'consultor') {
            return redirect()->route('consultor');
        }
        
        return redirect()->intended('dashboard');
    }

    return back()->withErrors([
        'identificacio' => 'Les credencials no coincideixen amb els nostres registres.',
    ])->onlyInput('identificacio');
});

Route::middleware('auth')->group(function () {
    Route::get('/gestor', [GestorController::class, 'index'])->name('gestor');
    Route::get('/consultor', [ConsultorController::class, 'index'])->name('consultor');
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
