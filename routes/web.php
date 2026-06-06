<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Central\RegisterController;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        
        // Página de bienvenida central
        Route::get('/', function () {
            return view('welcome');
        });

        // 🚀 TUS NUEVAS RUTAS DE REGISTRO CENTRAL
        // Muestra el formulario para crear un blog
        Route::get('/register', [RegisterController::class, 'showForm'])->name('central.register.form');
        
        // Procesa el formulario e inserta en la DB
        Route::post('/register', [RegisterController::class, 'register'])->name('central.register.submit');

    });
}