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

Route::get('auth/google', [LoginController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [LoginController::class, 'handleGoogleCallback']);

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // User Portal Routes
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/library', [BookBrowseController::class, 'index'])->name('library');
        Route::get('/bookings', [SeatBrowseController::class, 'index'])->name('bookings');
        Route::get('/my-requests', [\App\Http\Controllers\MyRequestsController::class, 'index'])->name('requests');
    });

    Route::post('/bookings/cancel', [BookingController::class, 'cancel'])->name('member.bookings.cancel');
    Route::post('/seats/{seat}/book', [BookingController::class, 'bookSeat'])->name('member.book.seat');
    Route::post('/tables/{coworkingTable}/book', [BookingController::class, 'bookTable'])->name('member.book.table');
    Route::post('/books/{book}/book', [BookingController::class, 'bookBook'])->name('member.book.book');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/alerts', [AdminDashboardController::class, 'alertsAPI'])->name('alerts.api');
    Route::get('/bookings', [BookingApprovalController::class, 'index'])->name('bookings');
    Route::get('/tables', [CoworkingTableController::class, 'index'])->name('tables');
    Route::post('/tables', [CoworkingTableController::class, 'store'])->name('tables.store');
    Route::put('/tables/{coworkingTable}', [CoworkingTableController::class, 'update'])->name('tables.update');
    Route::delete('/tables/{coworkingTable}', [CoworkingTableController::class, 'destroy'])->name('tables.destroy');
    Route::post('/seats/{seat}/toggle', [CoworkingTableController::class, 'toggleSeat'])->name('tables.toggleSeat');
    Route::post('/tables/{coworkingTable}/unlock-all', [CoworkingTableController::class, 'unlockAllSeats'])->name('tables.unlockAll');
    Route::post('/tables/{coworkingTable}/maintenance', [CoworkingTableController::class, 'flagMaintenance'])->name('tables.maintenance');
    Route::get('/books', [AdminBookController::class, 'index'])->name('books');
    Route::post('/books', [AdminBookController::class, 'store'])->name('books.store');
    Route::put('/books/{book}', [AdminBookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [AdminBookController::class, 'destroy'])->name('books.destroy');
    
    Route::get('/members', [\App\Http\Controllers\Admin\MemberController::class, 'index'])->name('members');
    Route::post('/members/{user}/promote', [\App\Http\Controllers\Admin\MemberController::class, 'promote'])->name('members.promote');

    Route::post('bookings/{booking}/approve', [BookingApprovalController::class, 'approve'])->name('bookings.approve');
    Route::post('bookings/{booking}/reject', [BookingApprovalController::class, 'reject'])->name('bookings.reject');
    Route::post('bookings/{booking}/handover', [BookingApprovalController::class, 'handover'])->name('bookings.handover');
    Route::get('export/bookings', [BookingApprovalController::class, 'exportCsv'])->name('export.bookings');
});

