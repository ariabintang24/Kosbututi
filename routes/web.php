<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Booking
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/{room}/form', [BookingController::class, 'form'])->name('booking.form');

    Route::post('/booking/{room}/submit', [BookingController::class, 'submit'])
        ->middleware('no-open-booking') // (sudah ada) kalau ada booking open, middleware akan balik ke form
        ->name('booking.submit');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{transaction}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // 🔁 [MOVE] Payment Return: sebaiknya di luar auth & GET saja agar tidak kena CSRF
    // (dipindah ke bawah setelah group auth)
    // Route::match(['GET', 'POST'], '/payment/return', [PaymentController::class, 'handleReturn'])->name('payment.return');

    // Payment: regenerate Snap token (user action → wajib login)
    Route::post('/payment/{transaction}/pay', [OrderController::class, 'pay'])->name('orders.pay');
});

// =============================
// PUBLIC WEBHOOKS / PUBLIC PAGES (no auth)
// =============================

// ✅ [ADD] Midtrans server-to-server notification (webhook):
//     - Harus public (di luar auth)
//     - Tanpa CSRF middleware (karena dipanggil server Midtrans, bukan browser user)
Route::post('/midtrans/callback', [PaymentController::class, 'handleCallback'])
    ->name('midtrans.callback')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);  // ✅ [ADD]

// ✏️ [CHANGE] Payment finish/return dari Midtrans (browser redirect):
//     - Cukup GET agar tidak kena CSRF
//     - Public route (tidak wajib login), kamu tetap verifikasi signature di controllernya
Route::get('/payment/return', [PaymentController::class, 'handleReturn'])->name('payment.return');

require __DIR__ . '/auth.php';
