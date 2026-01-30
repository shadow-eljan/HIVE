<?php

use App\Http\Controllers\BookBrowseController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MyRequestsController;
use App\Http\Controllers\SeatBrowseController;
use Illuminate\Support\Facades\Route;

// All member routes require authentication
Route::middleware('auth')->group(function () {
    // Main dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // User Portal Routes
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/library', [BookBrowseController::class, 'index'])->name('library');
        Route::get('/bookings', [SeatBrowseController::class, 'index'])->name('bookings');
        Route::get('/my-requests', [MyRequestsController::class, 'index'])->name('requests');
    });

    // Booking Management Routes
    Route::post('/bookings/cancel', [BookingController::class, 'cancel'])->name('member.bookings.cancel');
    Route::post('/seats/{seat}/book', [BookingController::class, 'bookSeat'])->name('member.book.seat');
    Route::post('/tables/{coworkingTable}/book', [BookingController::class, 'bookTable'])->name('member.book.table');
    Route::post('/books/{book}/book', [BookingController::class, 'bookBook'])->name('member.book.book');
});
