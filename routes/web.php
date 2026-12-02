<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\AdminContactMessageController;

// home page
Route::get('/', [BlogController::class, 'index']);


// for connecting route with controller
Route::get('/contact', [ContactController::class, 'index']);
Route::get('/about', [AboutController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store']);

Route::get('/posts/{id}', [BlogController::class, 'show']);
Route::post('/posts/{post_id}/comments', [CommentController::class, 'store']);
Route::post('/posts/{post_id}/like', [LikeController::class, 'store']);

// Admin Authentication
Route::get('/admin/login', function () {
    if (Auth::guard('admin')->check()) {
        return redirect('/admin/dashboard');
    }

    return view('admin.login');
})->name('login');

Route::post('/admin/login', [AdminAuthController::class, 'login']);

Route::post('/admin/logout', [AdminAuthController::class, 'logout']);

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware('auth:admin');

Route::get('/admin/posts/create', [PostController::class, 'create'])
    ->middleware('auth:admin');

    Route::post('/admin/posts', [PostController::class, 'store'])
    ->name('admin.posts.store')
    ->middleware('auth:admin');

    Route::get('/admin/posts/{id}/edit', [PostController::class, 'edit'])
    ->middleware('auth:admin');

    Route::put('/admin/posts/{id}', [PostController::class, 'update'])
    ->middleware('auth:admin');

    Route::delete('/admin/posts/{id}', [PostController::class, 'destroy'])
    ->middleware('auth:admin');

    // Admin Contact Messages
Route::get('/admin/contact-messages', [AdminContactMessageController::class, 'index'])
    ->middleware('auth:admin');

Route::get('/admin/contact-messages/{id}', [AdminContactMessageController::class, 'show'])
    ->middleware('auth:admin');

Route::delete('/admin/contact-messages/{id}', [AdminContactMessageController::class, 'destroy'])
    ->middleware('auth:admin');