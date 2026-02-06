<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlaygroundController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [DashboardController::class, 'public'])->name('home');

// Auth routes (Laravel built-in auth logic, custom controller + views)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated routes (shared dashboard)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Customer routes
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');

    Route::get('/playgrounds/{playground}/book', [BookingController::class, 'create'])->name('playgrounds.book');
    Route::post('/playgrounds/{playground}/book', [BookingController::class, 'store'])->name('playgrounds.book.store');
    Route::post('/playgrounds/{playground}/reviews', [ReviewController::class, 'store'])->name('playgrounds.reviews.store');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/bookings/{booking}/payment', [BookingController::class, 'payment'])->name('bookings.payment');
    Route::post('/bookings/{booking}/payment', [BookingController::class, 'storePayment'])->name('bookings.payment.store');
    Route::post('/bookings/{booking}/payment-proof', [BookingController::class, 'storePaymentProof'])->name('bookings.payment-proof.store');
});

// Owner + Superadmin: pengelolaan playground & booking (Superadmin tidak boleh akses Pengaturan Pembayaran)
Route::middleware(['auth', 'role:owner,superadmin'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/playgrounds', [PlaygroundController::class, 'myPlaygrounds'])->name('playgrounds.index');
    Route::get('/playgrounds/create', [PlaygroundController::class, 'create'])->name('playgrounds.create');
    Route::post('/playgrounds', [PlaygroundController::class, 'store'])->name('playgrounds.store');
    Route::get('/playgrounds/{playground}/edit', [PlaygroundController::class, 'edit'])->name('playgrounds.edit');
    Route::put('/playgrounds/{playground}', [PlaygroundController::class, 'update'])->name('playgrounds.update');
    Route::delete('/playgrounds/{playground}', [PlaygroundController::class, 'destroy'])->name('playgrounds.destroy');

    Route::get('/bookings', [BookingController::class, 'ownerBookings'])->name('bookings.index');
    Route::put('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::post('/bookings/{booking}/reject-payment', [BookingController::class, 'rejectPayment'])->name('bookings.reject-payment');
});

// Pengaturan Pembayaran: Owner dan Superadmin
Route::middleware(['auth', 'role:owner,superadmin', 'only.owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/payments', [\App\Http\Controllers\OwnerPaymentController::class, 'edit'])->name('payments.edit');
    Route::put('/payments', [\App\Http\Controllers\OwnerPaymentController::class, 'update'])->name('payments.update');
});

// Superadmin: Log Aktivitas, Soft Delete (Playground + User), Manajemen User
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'superadmin'])->name('dashboard');
    Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/soft-delete', [DashboardController::class, 'softDeleteIndex'])->name('soft-delete.index');
    Route::get('/playgrounds/trashed', [PlaygroundController::class, 'trashed'])->name('playgrounds.trashed');
    Route::post('/playgrounds/trashed/{id}/restore', [PlaygroundController::class, 'restore'])->name('playgrounds.restore');
    Route::post('/playgrounds/trashed/{id}/force-delete', [PlaygroundController::class, 'forceDestroy'])->name('playgrounds.force-destroy');
    Route::get('/users/trashed', [\App\Http\Controllers\Superadmin\UserController::class, 'trashed'])->name('users.trashed');
    Route::post('/users/trashed/{id}/restore', [\App\Http\Controllers\Superadmin\UserController::class, 'restore'])->name('users.restore');
    Route::post('/users/trashed/{id}/force-delete', [\App\Http\Controllers\Superadmin\UserController::class, 'forceDestroy'])->name('users.force-destroy');
    Route::resource('users', \App\Http\Controllers\Superadmin\UserController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::put('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.update-role');

    Route::get('/playgrounds', [AdminController::class, 'playgrounds'])->name('playgrounds.index');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings.index');
    Route::put('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::post('/bookings/{booking}/reject-payment', [BookingController::class, 'rejectPayment'])->name('bookings.reject-payment');
});

// Public playground routes (detail listing)
Route::get('/playgrounds', [PlaygroundController::class, 'index'])->name('playgrounds.index');
Route::get('/playgrounds/{playground}', [PlaygroundController::class, 'show'])->name('playgrounds.show');
