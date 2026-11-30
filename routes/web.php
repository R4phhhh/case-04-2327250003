<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AnnouncementController;

// HALAMAN UTAMA
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// LOGIN DAN REGISTRASI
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
});

// LOGIN ADMIN
Route::get('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'loginStore'])
    ->name('admin.login.store');

// HALAMAN PENGGUNA
Route::middleware(['auth', 'role:user'])->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // DASHBOARD
    Route::get('/dashboard', [UserController::class, 'dashboard'])
        ->name('dashboard');

    // DAFTAR TIPE KAMAR
    Route::get('/room', [RoomTypeController::class, 'index'])
        ->name('room.index');

    // DETAIL TIPE KAMAR
    Route::get('/room/{roomType}', [RoomTypeController::class, 'show'])
        ->name('room.show');

    // FORM PEMESANAN
    Route::get('/room/{roomType}/booking', [BookingController::class, 'create'])
        ->name('bookings.create');

    // PROSES PEMESANAN
    Route::post('/bookings', [BookingController::class, 'store'])
        ->name('bookings.store');

    // DAFTAR PEMESANAN
    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('bookings.index');

    // DETAIL PEMESANAN
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])
        ->name('bookings.show');

    // BATALKAN PEMESANAN
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])
        ->name('bookings.cancel');

    // FORM PEMBAYARAN
    Route::get('/bookings/{booking}/payment', [PaymentController::class, 'create'])
        ->name('payment.create');

    // KIRIM BUKTI PEMBAYARAN
    Route::post('/bookings/{booking}/payment', [PaymentController::class, 'store'])
        ->name('payment.store');

    // PENGUMUMAN
    Route::get('/announcements', [AnnouncementController::class, 'index'])
        ->name('announcements.index');
});


// HALAMAN ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // LOGOUT ADMIN
        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');

        // DASHBOARD
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');


        // PENDAFTARAN PENGGUNA
        Route::get('/registrations', [AdminController::class, 'registrations'])
            ->name('registrations');

        Route::patch('/registrations/{user}', [AdminController::class, 'registrationUpdate'])
            ->name('registrations.update');


        // KELOLA TIPE KAMAR
        Route::get('/room-types', [AdminController::class, 'roomTypes'])
            ->name('room-types');

        Route::get('/room-types/create', [AdminController::class, 'roomTypeCreate'])
            ->name('room-types.create');

        Route::post('/room-types', [AdminController::class, 'roomTypeStore'])
            ->name('room-types.store');

        Route::get('/room-types/{roomType}/edit', [AdminController::class, 'roomTypeEdit'])
            ->name('room-types.edit');

        Route::put('/room-types/{roomType}', [AdminController::class, 'roomTypeUpdate'])
            ->name('room-types.update');

        Route::delete('/room-types/{roomType}', [AdminController::class, 'roomTypeDelete'])
            ->name('room-types.delete');


        // KELOLA KAMAR
        Route::get('/room', [AdminController::class, 'rooms'])
            ->name('room');

        Route::post('/room', [AdminController::class, 'roomStore'])
            ->name('room.store');

        Route::put('/room/{room}', [AdminController::class, 'roomUpdate'])
            ->name('room.update');

        Route::delete('/room/{room}', [AdminController::class, 'roomDelete'])
            ->name('room.delete');


        // KELOLA PEMESANAN
        Route::get('/bookings', [AdminController::class, 'bookings'])
            ->name('bookings');

        Route::patch('/bookings/{booking}', [AdminController::class, 'bookingUpdate'])
            ->name('bookings.update');


        // KELOLA PEMBAYARAN
        Route::get('/payments', [AdminController::class, 'payments'])
            ->name('payments');

        Route::patch('/payments/{payment}', [AdminController::class, 'paymentUpdate'])
            ->name('payments.update');

        // KELOLA PENGUMUMAN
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

        Route::patch('/notifications/{notification}/read', function (string $notification) {

            $item = auth()->user()
                ->notifications()
                ->findOrFail($notification);

            $item->markAsRead();

            return back();

        })->name('notifications.read');
    });

Route::get('/payment-proof/{paymentId}', [PaymentController::class, 'showProof'])
        ->middleware('auth')
        ->name('payment.proof');