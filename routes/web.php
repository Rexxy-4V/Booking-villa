<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Public & Auth
Route::get('/', [UserController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/rooms', [UserController::class, 'rooms'])->name('rooms');
Route::post('/contact-send', [UserController::class, 'sendEmail'])->name('contact.send');

// User Routes (Harus Login)
Route::middleware(['auth'])->group(function () {
    Route::post('/book', [UserController::class, 'storeBooking'])->name('book.room');
    Route::get('/my-bookings', [UserController::class, 'history'])->name('my-bookings');
});

// Admin Routes (Harus Login & Role Admin)
Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')      // URL diawali /admin/...
    ->name('admin.')       // Nama route diawali admin.... (PENTING!)
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::patch('/booking/{id}/update', [App\Http\Controllers\AdminController::class, 'updateStatus'])->name('booking.update');

        // Update Status Booking (INI YANG ERROR SEBELUMNYA)
        // Nama lengkapnya jadi: admin.booking.update
        Route::delete('/booking/{id}', [AdminController::class, 'destroy'])->name('booking.destroy');
});


