<?php

use App\Http\Controllers\{
    ProductController,
    OrderController,
    PaymentController,
    FeatureController
};
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckFeature;

// Auth routes (from Breeze)
require __DIR__.'/auth.php';

// Public routes
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Cart routes
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
    Route::post('/cart/add/{product}', [OrderController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update/{product}', [OrderController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/remove/{product}', [OrderController::class, 'removeFromCart'])->name('cart.remove');
    
    // Order routes
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'placeOrder'])->name('checkout.place');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    
    // Payment routes
    Route::get('/payment/{order}/process', [PaymentController::class, 'process'])->name('payment.process');
    Route::get('/payment/{order}/success', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/{order}/pending', [PaymentController::class, 'pending'])->name('payment.pending');
    Route::get('/payment/{order}/error', [PaymentController::class, 'error'])->name('payment.error');
});

// Payment notification webhook (from Midtrans)
Route::post('/payment/notification', [PaymentController::class, 'notification']);

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // Product management
    Route::resource('products', ProductController::class)->except(['index', 'show']);
    Route::get('/products', [ProductController::class, 'adminIndex'])->name('products.index');
    
    // Order management
    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index');
    Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    
    // Feature toggle
    Route::get('/features', [FeatureController::class, 'index'])->name('features.index');
    Route::put('/features/{feature}', [FeatureController::class, 'update'])->name('features.update');
});

// Feature-based routes
Route::middleware(['auth', 'feature:promotions'])->group(function () {
    Route::get('/promotions', function () {
        return view('promotions.index');
    })->name('promotions.index');
});

Route::middleware(['auth', 'feature:flash-sale'])->group(function () {
    Route::get('/flash-sale', function () {
        return view('flash-sale.index');
    })->name('flash-sale.index');
});