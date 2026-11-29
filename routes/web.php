<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AnnouncementController;

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect()->route('login');
});

// LOGIN DAN REGISTRASI PENGGUNA
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'registerStore'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'loginStore'])
        ->name('login.store');

    // LOGIN ADMIN
    Route::get('/admin/login', [AdminAuthController::class, 'login'])
        ->name('admin.login');

    Route::post('/admin/login', [AdminAuthController::class, 'loginStore'])
        ->name('admin.login.store');
});

// HALAMAN PENGGUNA
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [UserController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::patch('/cart/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders/{order}/payment', [PaymentController::class, 'create'])
        ->name('payment.create');

    Route::post('/orders/{order}/payment', [PaymentController::class, 'store'])
        ->name('payment.store');

    Route::get('/announcements', [AnnouncementController::class, 'index'])
        ->name('announcements.index');
});

// HALAMAN ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // PENDAFTARAN
        Route::get('/registrations', [AdminController::class, 'registrations'])
            ->name('registrations');

        Route::patch('/registrations/{user}', [AdminController::class, 'registrationUpdate'])
            ->name('registrations.update');

        // PRODUK
        Route::get('/products', [AdminController::class, 'products'])
            ->name('products');

        Route::get('/products/create', [AdminController::class, 'productCreate'])
            ->name('products.create');

        Route::post('/products', [AdminController::class, 'productStore'])
            ->name('products.store');

        Route::get('/products/{product}/edit', [AdminController::class, 'productEdit'])
            ->name('products.edit');

        Route::put('/products/{product}', [AdminController::class, 'productUpdate'])
            ->name('products.update');

        Route::delete('/products/{product}', [AdminController::class, 'productDelete'])
            ->name('products.delete');

        // PESANAN
        Route::get('/orders', [AdminController::class, 'orders'])
            ->name('orders');

        Route::patch('/orders/{order}', [AdminController::class, 'orderUpdate'])
            ->name('orders.update');

        // PEMBAYARAN
        Route::get('/payments', [AdminController::class, 'payments'])
            ->name('payments');

        Route::patch('/payments/{payment}', [AdminController::class, 'paymentUpdate'])
            ->name('payments.update');

        // PENGUMUMAN
        Route::get('/announcements', [AdminController::class, 'announcements'])
            ->name('announcements');

        Route::get('/announcements/create', [AdminController::class, 'announcementCreate'])
            ->name('announcements.create');

        Route::post('/announcements', [AdminController::class, 'announcementStore'])
            ->name('announcements.store');

        Route::get('/announcements/{announcement}/edit', [AdminController::class, 'announcementEdit'])
            ->name('announcements.edit');

        Route::put('/announcements/{announcement}', [AdminController::class, 'announcementUpdate'])
            ->name('announcements.update');

        Route::delete('/announcements/{announcement}', [AdminController::class, 'announcementDelete'])
            ->name('announcements.delete');
    });