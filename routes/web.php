<?php

use App\Http\Controllers\loginController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/quienes-somos', 'quienes-somos')->name('quienes-somos');
Route::view('/blog', 'blog')->name('blog');
Route::view('/contacto', 'contacto')->name('contacto');

Route::middleware('guest')->group(function () {
    Route::get('/login', [loginController::class, 'index'])->name('login');
    Route::post('/login', [loginController::class, 'authenticate']);
});

Route::middleware('auth')->group(function () {
    //Rutas exclisivas del usuario.
});

Route::post('/logout', [loginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');