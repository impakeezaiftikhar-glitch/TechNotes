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
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\VendorAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;

// home page
Route::get('/', [BlogController::class, 'index']);


// Shopping Cart
Route::get('/cart', function () {
    return view('shop.cart');
})->name('shop.cart');

// Checkout Page
Route::get('/checkout', function () {
    return view('shop.checkout');
})->name('shop.checkout');

Route::post('/checkout', [OrderController::class, 'store'])
    ->name('shop.order.store');

    // Safepay Checkout
Route::post('/checkout/safepay', [OrderController::class, 'safepayCheckout'])
    ->name('safepay.checkout');

// Book Store Homepage
Route::get('/shop', [ShopController::class, 'index'])
    ->name('shop.index');

// Book Category
Route::get('/shop/category/{id}', [ShopController::class, 'category'])
    ->name('shop.category');

    // Book Details
Route::get('/shop/book/{id}', [ShopController::class, 'book'])
    ->name('shop.book');

    // Order Confirmation Page
Route::get('/order-confirmation/{id}', [OrderController::class, 'confirmation'])
    ->name('shop.order.confirmation');


// Safepay Payment Success
Route::get('/payment/safepay/success', [OrderController::class, 'safepaySuccess'])
    ->name('safepay.success');

// Safepay Payment Cancel
Route::get('/payment/safepay/cancel', [OrderController::class, 'safepayCancel'])
    ->name('safepay.cancel');


    // Safepay Webhook
Route::post('/payment/safepay/webhook', [OrderController::class, 'safepayWebhook'])
    ->name('safepay.webhook');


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


    // Admin Orders Routes
Route::get('/admin/orders', [AdminOrderController::class, 'index'])
    ->middleware('auth:admin')
    ->name('admin.orders.index');

    Route::get('/admin/orders/{id}', [AdminOrderController::class, 'show'])
    ->middleware('auth:admin')
    ->name('admin.orders.show');

    Route::post('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])
    ->middleware('auth:admin')
    ->name('admin.orders.updateStatus');


    // Admin Product Management

Route::get('/admin/products', [AdminProductController::class, 'index'])
    ->middleware('auth:admin');

Route::get('/admin/products/create', [AdminProductController::class, 'create'])
    ->middleware('auth:admin');

Route::post('/admin/products', [AdminProductController::class, 'store'])
    ->middleware('auth:admin');

Route::get('/admin/products/{id}/edit', [AdminProductController::class, 'edit'])
    ->middleware('auth:admin');

Route::put('/admin/products/{id}', [AdminProductController::class, 'update'])
    ->middleware('auth:admin');

Route::delete('/admin/products/{id}', [AdminProductController::class, 'destroy'])
    ->middleware('auth:admin');



// Vendor Authentication Routes

Route::get('/vendor/register', function () {
    return view('vendor.register');
});

Route::post('/vendor/register', [VendorAuthController::class, 'register'])
    ->name('vendor.register');

Route::get('/vendor/login', function () {
    return view('vendor.login');
});

Route::post('/vendor/login', [VendorAuthController::class, 'login'])
    ->name('vendor.login');

Route::post('/vendor/logout', [VendorAuthController::class, 'logout'])
    ->name('vendor.logout');
