<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CustomizationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;

/* |-------------------------------------------------------------------------- | Authentication Routes |-------------------------------------------------------------------------- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class , 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class , 'login']);
    Route::get('/register', [AuthController::class , 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class , 'register']);
    Route::get('/forgot-password', [AuthController::class , 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class , 'forgotPassword'])->name('password.email');
});

Route::post('/logout', [AuthController::class , 'logout'])->name('logout')->middleware('auth');

/* |-------------------------------------------------------------------------- | Public Routes |-------------------------------------------------------------------------- */
Route::get('/', [HomeController::class , 'index'])->name('home');
Route::get('/products', [ProductController::class , 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class , 'show'])->name('products.show');
Route::post('/api/calculate-price', [ProductController::class , 'calculatePrice'])->name('api.calculate-price');

/* |-------------------------------------------------------------------------- | Authenticated User Routes |-------------------------------------------------------------------------- */
Route::middleware('auth')->group(function () {
    // Cart
    Route::get('/cart', [CartController::class , 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class , 'add'])->name('cart.add');
    Route::patch('/cart/{cartItem}', [CartController::class , 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class , 'remove'])->name('cart.remove');

    // Checkout & Orders
    Route::get('/checkout', [OrderController::class , 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class , 'placeOrder'])->name('checkout.place');
    Route::get('/order-success/{order}', [OrderController::class , 'success'])->name('order.success');
    Route::get('/my-orders', [OrderController::class , 'myOrders'])->name('orders.index');
    Route::get('/my-orders/{order}', [OrderController::class , 'show'])->name('orders.show');

    // Profile
    Route::get('/profile', [ProfileController::class , 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class , 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class , 'updatePassword'])->name('profile.password');
});

/* |-------------------------------------------------------------------------- | Admin Routes |-------------------------------------------------------------------------- */
Route::prefix('admin')->name('admin.')->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/', [DashboardController::class , 'index'])->name('dashboard');

    // Products
    Route::resource('products', AdminProductController::class);
    Route::delete('products/image/{productImage}', [AdminProductController::class , 'deleteImage'])->name('products.image.delete');
    Route::patch('products/image/{productImage}/primary', [AdminProductController::class , 'setPrimaryImage'])->name('products.image.primary');

    // Customizations
    Route::resource('customizations', CustomizationController::class);

    // Orders
    Route::get('orders', [AdminOrderController::class , 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class , 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class , 'updateStatus'])->name('orders.status');

    // Users
    Route::get('users', [UserController::class , 'index'])->name('users.index');
    Route::get('users/{user}', [UserController::class , 'show'])->name('users.show');

    // Payments
    Route::get('payments', [PaymentController::class , 'index'])->name('payments.index');

    // Reports
    Route::get('reports', [ReportController::class , 'index'])->name('reports.index');
});
