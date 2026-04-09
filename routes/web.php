<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminInquiryController;

// ============================================================
//  PUBLIC ROUTES
// ============================================================
Route::get('/',          [HomeController::class,    'index'])->name('home');
Route::get('/about',     [AboutController::class,   'index'])->name('about');
Route::get('/gallery',   [GalleryController::class, 'index'])->name('gallery');
Route::get('/contact',   [ContactController::class, 'index'])->name('contact');
Route::post('/contact',  [ContactController::class, 'store'])->name('contact.store');

// ============================================================
//  ADMIN AUTH
// ============================================================
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login',  [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout',[AdminAuthController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware('auth')->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Inquiries
        Route::get('/inquiries',          [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/{id}',     [AdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::delete('/inquiries/{id}',  [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');
        Route::patch('/inquiries/{id}/read', [AdminInquiryController::class, 'markRead'])->name('inquiries.read');

        // Gallery
        Route::get('/gallery',          [AdminGalleryController::class, 'index'])->name('gallery.index');
        Route::get('/gallery/create',   [AdminGalleryController::class, 'create'])->name('gallery.create');
        Route::post('/gallery',         [AdminGalleryController::class, 'store'])->name('gallery.store');
        Route::get('/gallery/{id}/edit',[AdminGalleryController::class, 'edit'])->name('gallery.edit');
        Route::put('/gallery/{id}',     [AdminGalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{id}',  [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');
    });
});
