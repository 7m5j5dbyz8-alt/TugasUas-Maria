<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;

Route::get('/', [ActivityController::class, 'index'])->name('home');
Route::get('/uploads/{path}', function (string $path) {
    abort_unless(Storage::disk('public')->exists($path), 404);

    return response()->file(Storage::disk('public')->path($path));
})->where('path', '.*')->name('uploads.show');
Route::get('/news/{news}', [\App\Http\Controllers\NewsController::class, 'show'])->name('news.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/admin', [ActivityController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/activities', [ActivityController::class, 'activities'])->name('admin.activities.index');
    Route::get('/admin/users', [App\Http\Controllers\UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [App\Http\Controllers\UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [App\Http\Controllers\UserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [App\Http\Controllers\UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [App\Http\Controllers\UserController::class, 'destroy'])->name('admin.users.destroy');

    Route::get('/admin/create', [ActivityController::class, 'create'])->name('admin.create');
    Route::post('/admin/store', [ActivityController::class, 'store'])->name('admin.store');
    Route::get('/admin/{activity}/edit', [ActivityController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/{activity}', [ActivityController::class, 'update'])->name('admin.update');
    Route::delete('/admin/{activity}', [ActivityController::class, 'destroy'])->name('admin.destroy');

        // News CRUD for admin
        Route::get('/admin/news', [\App\Http\Controllers\NewsController::class, 'index'])->name('admin.news.index');
        Route::get('/admin/news/create', [\App\Http\Controllers\NewsController::class, 'create'])->name('admin.news.create');
        Route::post('/admin/news', [\App\Http\Controllers\NewsController::class, 'store'])->name('admin.news.store');
        Route::get('/admin/news/{news}/edit', [\App\Http\Controllers\NewsController::class, 'edit'])->name('admin.news.edit');
        Route::put('/admin/news/{news}', [\App\Http\Controllers\NewsController::class, 'update'])->name('admin.news.update');
        Route::delete('/admin/news/{news}', [\App\Http\Controllers\NewsController::class, 'destroy'])->name('admin.news.destroy');
});

// dev test route removed after verification


