<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminCarController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminSettingController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cars', [HomeController::class, 'cars'])->name('cars.index');
Route::get('/cars/{car}', [HomeController::class, 'show'])->name('cars.show');

Route::get('/book/{car}', [BookingController::class, 'create'])->name('booking.create');
Route::post('/book/{car}', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/summary/{booking}', [BookingController::class, 'summary'])->name('booking.summary');

// CMS Pages
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/contact-us', [PageController::class, 'contact'])->name('contact');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/refund-policy', [PageController::class, 'refund'])->name('refund');

// Admin Panel Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/notifications/unread-count', [AdminController::class, 'unreadCount'])->name('notifications.unreadCount');
    Route::post('/notifications/mark-read', [AdminController::class, 'markAllRead'])->name('notifications.markRead');
    
    // Admin Cars
    Route::get('/cars', [AdminCarController::class, 'index'])->name('cars.index');
    Route::get('/cars/create', [AdminCarController::class, 'create'])->name('cars.create');
    Route::post('/cars', [AdminCarController::class, 'store'])->name('cars.store');
    Route::get('/cars/{car}/edit', [AdminCarController::class, 'edit'])->name('cars.edit');
    Route::put('/cars/{car}', [AdminCarController::class, 'update'])->name('cars.update');
    Route::delete('/cars/{car}', [AdminCarController::class, 'destroy'])->name('cars.destroy');

    // Admin Bookings
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.updateStatus');

    // Admin Settings
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
});
