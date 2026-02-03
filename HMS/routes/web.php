<?php

use Illuminate\Support\Facades\Route;

// Welcome/Landing Page
Route::get('/', function () {
    return view('welcome');
});

// Profile Routes (authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/settings', [App\Http\Controllers\ProfileController::class, 'updateSettings'])->name('profile.settings');
    
    // Notifications
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
});

// Include separate route files
require __DIR__.'/auth.php';
require __DIR__.'/member.php';
require __DIR__.'/admin.php';

