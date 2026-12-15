<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HotelController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\PublicController;

Route::get('/', function () {
    return view('pages.index');
});
Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/hotels', function () {
    $hotels = \App\Models\Hotel::latest()->get();

    return view('pages.hotels', compact('hotels'));
});

Route::get('/hotel-detail/{hotel}', function (\App\Models\Hotel $hotel) {
    $hotel->load(['features', 'rooms']);

    return view('pages.hotel-pages', compact('hotel'));
})->name('hotel.detail');

Route::get('/attractions', function () {
    return view('pages.attractions');
});
Route::get('/news', function () {
    return view('pages.news');
});
Route::get('/contact', [PublicController::class, 'contact'])
    ->name('contact');

Route::post('/contact/booking', [PublicController::class, 'storeBooking'])
    ->name('contact.booking');

Route::post('/contact/message', [PublicController::class, 'storeMessage'])
    ->name('contact.message');

// Customer Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Dashboard

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource('hotels', HotelController::class);
        Route::resource('features', FeatureController::class);
        Route::resource('rooms', RoomController::class);
        Route::resource('bookings', BookingController::class);
        Route::resource('messages', MessageController::class);

    });

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';