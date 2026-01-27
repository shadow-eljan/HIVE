<?php

use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\BookingApprovalController;
use App\Http\Controllers\Admin\CoworkingTableController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\BookBrowseController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\SeatBrowseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/seats', [SeatBrowseController::class, 'index'])->name('member.seats.index');
    Route::get('/books', [BookBrowseController::class, 'index'])->name('member.books.index');

    Route::post('/seats/{seat}/book', [BookingController::class, 'bookSeat'])->name('member.book.seat');
    Route::post('/books/{book}/book', [BookingController::class, 'bookBook'])->name('member.book.book');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('tables', CoworkingTableController::class);
    Route::resource('books', AdminBookController::class);

    Route::get('bookings', [BookingApprovalController::class, 'index'])->name('bookings.index');
    Route::patch('bookings/{booking}', [BookingApprovalController::class, 'update'])->name('bookings.update');
});

