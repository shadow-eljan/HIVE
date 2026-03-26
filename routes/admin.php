<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\BookingApprovalController;
use App\Http\Controllers\Admin\CoworkingTableController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MemberController;
use Illuminate\Support\Facades\Route;

// All admin routes require authentication and admin role
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/alerts', [AdminDashboardController::class, 'alertsAPI'])->name('alerts.api');

    // Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/analytics/data', [AnalyticsController::class, 'data'])->name('analytics.data');
    Route::get('/analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');

    // Booking Approval Management
    Route::get('/bookings', [BookingApprovalController::class, 'index'])->name('bookings');
    Route::get('/returns', [BookingApprovalController::class, 'returns'])->name('returns'); // New page
    Route::post('bookings/{booking}/approve', [BookingApprovalController::class, 'approve'])->name('bookings.approve');
    Route::post('bookings/{booking}/reject', [BookingApprovalController::class, 'reject'])->name('bookings.reject');
    Route::post('bookings/{booking}/handover', [BookingApprovalController::class, 'handover'])->name('bookings.handover');
    Route::post('bookings/{booking}/return', [BookingApprovalController::class, 'confirmReturn'])->name('bookings.return'); // New action

    // Extension Requests
    Route::post('bookings/{booking}/extension/approve', [BookingApprovalController::class, 'approveExtension'])->name('extension.approve');
    Route::post('bookings/{booking}/extension/reject', [BookingApprovalController::class, 'rejectExtension'])->name('extension.reject');

    Route::get('export/bookings', [BookingApprovalController::class, 'exportCsv'])->name('export.bookings');

    // Coworking Table Management
    Route::get('/tables', [CoworkingTableController::class, 'index'])->name('tables');
    Route::post('/tables', [CoworkingTableController::class, 'store'])->name('tables.store');
    Route::put('/tables/{coworkingTable}', [CoworkingTableController::class, 'update'])->name('tables.update');
    Route::delete('/tables/{coworkingTable}', [CoworkingTableController::class, 'destroy'])->name('tables.destroy');
    Route::post('/seats/{seat}/toggle', [CoworkingTableController::class, 'toggleSeat'])->name('tables.toggleSeat');
    Route::post('/seats/{seat}/set-status', [CoworkingTableController::class, 'setSeatStatus'])->name('tables.setSeatStatus');
    Route::post('/tables/{coworkingTable}/unlock-all', [CoworkingTableController::class, 'unlockAllSeats'])->name('tables.unlockAll');
    Route::post('/tables/{coworkingTable}/maintenance', [CoworkingTableController::class, 'flagMaintenance'])->name('tables.maintenance');
    Route::get('/tables/{coworkingTable}/bookings', [CoworkingTableController::class, 'bookings'])->name('tables.bookings');
    Route::post('/workspace/lockdown', [CoworkingTableController::class, 'toggleLockdown'])->name('workspace.lockdown');
    
    // Book Management
    Route::get('/books', [AdminBookController::class, 'index'])->name('books');
    Route::get('/books/{book}/borrowers', [AdminBookController::class, 'borrowers'])->name('books.borrowers');
    Route::post('/books', [AdminBookController::class, 'store'])->name('books.store');
    Route::get('/books/fetch/{isbn}', [AdminBookController::class, 'fetchFromOpenLibrary'])->name('books.fetch');
    Route::put('/books/{book}', [AdminBookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [AdminBookController::class, 'destroy'])->name('books.destroy');
    Route::post('/books/{book}/restore', [AdminBookController::class, 'restore'])->name('books.restore');

    // Member Management (requires super_admin or permission)
    Route::get('/members', [MemberController::class, 'index'])->name('members');
    Route::post('/members/{user}/promote', [MemberController::class, 'promote'])->name('members.promote');
    Route::post('/members/{user}/demote', [MemberController::class, 'demote'])->name('members.demote');
    Route::delete('/members/{user}', [MemberController::class, 'destroy'])->name('members.destroy');

    // Permission Management (super_admin only)
    Route::get('/members/{user}/permissions', [MemberController::class, 'editPermissions'])->name('members.permissions');
    Route::post('/members/{user}/permissions', [MemberController::class, 'updatePermissions'])->name('members.permissions.update');
    Route::post('/members/{user}/grant-permission', [MemberController::class, 'grantPermission'])->name('members.grant-permission');
    Route::post('/members/{user}/revoke-permission', [MemberController::class, 'revokePermission'])->name('members.revoke-permission');

    // User History & Profile (requires super_admin or permission)
    Route::get('/members/{user}/history', [MemberController::class, 'viewHistory'])->name('members.history');
    Route::get('/members/{user}/profile', [MemberController::class, 'show'])->name('members.show');
    Route::post('settings/save', [MemberController::class, 'saveSettings'])->name('settings.save');
});
