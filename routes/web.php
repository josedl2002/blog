<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/quienes-somos', 'quienes-somos')->name('quienes-somos');
Route::view('/blog', 'blog')->name('blog');
Route::view('/donar', 'donaciones')->name('donar');
Route::view('/contacto', 'contacto')->name('contacto');