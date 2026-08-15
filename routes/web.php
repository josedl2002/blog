<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/quienes-somos', 'quienes-somos')->name('quienes-somos');

Route::get('/blog', [PostController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [PostController::class, 'show'])->name('blog.show');
Route::view('/donar', 'donaciones')->name('donar');
Route::view('/contacto', 'contacto')->name('contacto');

Route::view('/contacto', 'contacto')->name('contacto');

Route::prefix('admin')->group(function () {
    Route::redirect('/', '/admin/posts');

    Route::resource('posts', AdminPostController::class)
        ->except(['show'])
        ->names('admin.posts');

    Route::post('/posts/{post}/toggle', [AdminPostController::class, 'toggleActive'])
        ->name('admin.posts.toggle');

    Route::resource('categories', CategoryController::class)
        ->except(['show', 'create', 'edit'])
        ->names('admin.categories');
});
