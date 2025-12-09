<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/{slug}', [TourController::class, 'show'])->name('tours.show');

Route::get('/tours/{slug}/book', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.post');
    
    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
        
        Route::get('/banner', [AdminController::class, 'editBanner'])->name('banner');
        Route::post('/banner', [AdminController::class, 'updateBanner'])->name('banner.update');
        
        Route::get('/content', [AdminController::class, 'editContent'])->name('content');
        Route::post('/content', [AdminController::class, 'updateContent'])->name('content.update');
        
        Route::get('/tours-banner', [AdminController::class, 'editToursBanner'])->name('tours.banner');
        Route::post('/tours-banner', [AdminController::class, 'updateToursBanner'])->name('tours.banner.update');
        
        Route::get('/tours', [AdminController::class, 'tours'])->name('tours');
        Route::get('/tours/create', [AdminController::class, 'createTour'])->name('tours.create');
        Route::post('/tours', [AdminController::class, 'storeTour'])->name('tours.store');
        Route::get('/tours/{id}/edit', [AdminController::class, 'editTour'])->name('tours.edit');
        Route::put('/tours/{id}', [AdminController::class, 'updateTour'])->name('tours.update');
        Route::delete('/tours/{id}', [AdminController::class, 'destroyTour'])->name('tours.destroy');
        
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings/{id}', [AdminController::class, 'updateSetting'])->name('settings.update');
    });
});
