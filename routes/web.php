<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TravelerController;

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';

Route::get('/', [HomeController::class, 'landing'])->name('landingpage');

Route::get('/home', [HomeController::class, 'index'])
    // ->middleware(['auth'])
    ->name('home');

Route::middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/agency/dashboard', function () {
        return view('agency.dashboard');
    })->name('agency.dashboard');

    // Route::get('/traveler/dashboard', function () {
    //     return view('traveler.dashboard');
    // })->name('traveler.dashboard');
  Route::get('/traveler/dashboard', [TravelerController::class, 'dashboard'])
        ->name('traveler.dashboard');

});

Route::post('/traveler/logout', [AuthenticatedSessionController::class, 'travelerLogout'])
    ->middleware('auth')
    ->name('traveler.logout');


Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::delete('/admin/users/{id}', [AdminController::class, 'destroy'])->name('admin.users.destroy');
Route::delete('/admin/agencies/{id}', [AdminController::class, 'destroyAgency'])->name('admin.agencies.destroy');
Route::patch('/admin/agencies/{id}/approve', [AdminController::class, 'approveAgency'])
    ->name('admin.agencies.approve');

Route::get('/packages/search', [PackageController::class, 'search'])->name('packages.search');
// Package resource routes
Route::resource('packages', PackageController::class);
Route::get('/agency/dashboard', [PackageController::class, 'index'])->name('agency.dashboard');
Route::post('agencies/{agency}/packages', [PackageController::class, 'storePackage'])->name('agencies.packages.store');
Route::put('agencies/{agency}/packages/{package}', [PackageController::class, 'updatePackage'])->name('agencies.packages.update');
Route::delete('agencies/{agency}/packages/{package}', [PackageController::class, 'destroyPackage'])->name('agencies.packages.destroy');

Route::get('/tour/{id}', [PackageController::class, 'show']);

Route::post('/packages/{package}/reviews', [ReviewController::class, 'store'])
    ->name('reviews.store');

Route::get('/packages/{package}/booking-form', [BookingController::class, 'showBookingForm'])
     ->name('packages.booking');

// Route::post('/packages/{package}/book', [PackageController::class, 'book'])
//      ->name('packages.book');


Route::post('/packages/{id}/book', [BookingController::class, 'store'])->name('packages.book');


Route::middleware(['auth'])->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{package}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});


use App\Http\Controllers\PromoController;

Route::middleware(['auth'])->group(function () {
    Route::resource('promos', PromoController::class);
});

Route::post('/validate-promo', [PromoController::class, 'validatePromo'])->name('promo.validate');

Route::get('/payment/checkout/{booking}', [PaymentController::class, 'checkout'])
    ->name('payment.checkout');

// Route::post('/initiate-payment', [PaymentController::class, 'initiatePayment']);
// Route::post('/verify-payment', [PaymentController::class, 'verifyPayment']);
Route::post('/api/initiate-payment', [PaymentController::class, 'initiatePayment']);
Route::post('/api/verify-payment', [PaymentController::class, 'verifyPayment']);

Route::get('/booking/confirmation/{id}', [BookingController::class, 'confirmation'])
     ->name('booking.confirmation');
// web.php
Route::get('/reviews/latest', [HomeController::class, 'latestReviews']);


// Route::delete('/bookings/{booking}', [TravelerController::class, 'destroy'])
//         ->name('bookings.destroy');
// routes/web.php
Route::patch('/bookings/{booking}/cancel', [TravelerController::class, 'destroy'])
    ->name('bookings.cancel');
Route::get('/bookings/{booking}', [TravelerController::class, 'show'])
        ->name('bookings.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/reviews/{review}/edit', [TravelerController::class, 'editReview'])
        ->name('reviews.edit');
    Route::put('/reviews/{review}', [TravelerController::class, 'updateReview'])
        ->name('reviews.update');
    Route::delete('/reviews/{review}', [TravelerController::class, 'destroyReview'])
        ->name('reviews.destroy');
});
