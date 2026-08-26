<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactoController as AdminContactoController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::view('/quienes-somos', 'quienes-somos')->name('quienes-somos');

Route::get('/blog', [PostController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [PostController::class, 'show'])->name('blog.show');
Route::view('/donar', 'donaciones')->name('donar');
Route::get('/contacto', [ContactoController::class, 'index'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');
Route::view('/politica-privacidad', 'politica-privacidad')->name('politica-privacidad');
Route::post('/suscripcion', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

Route::middleware('guest')->group(function () {
    Route::get('/login', [loginController::class, 'index'])->name('login');
    Route::post('/login', [loginController::class, 'authenticate']);
});

Route::middleware('auth')->group(function () {
    // Rutas exclisivas del usuario.
    Route::prefix('admin')->group(function () {
        Route::redirect('/', '/admin/posts');

        Route::resource('posts', AdminPostController::class)
            ->except(['show'])
            ->names('admin.posts');

        Route::post('/posts/{post}/toggle', [AdminPostController::class, 'toggleActive'])
            ->name('admin.posts.toggle');

        Route::post('/posts/{post}/featured', [AdminPostController::class, 'toggleFeatured'])
            ->name('admin.posts.featured');

        Route::resource('categories', CategoryController::class)
            ->except(['show', 'create', 'edit'])
            ->names('admin.categories');

        Route::resource('contactos', AdminContactoController::class)
            ->only(['index', 'destroy'])
            ->parameters(['contactos' => 'interesado'])
            ->names('admin.contactos');

        Route::post('/contactos/{interesado}/toggle-leido', [AdminContactoController::class, 'toggleLeido'])
            ->name('admin.contactos.toggle-leido');

        Route::get('password', [AdminUserController::class, 'edit'])
            ->name('admin.password.edit');
        Route::put('password', [AdminUserController::class, 'update'])
            ->name('admin.password.update');
    });
});

Route::post('/logout', [loginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
