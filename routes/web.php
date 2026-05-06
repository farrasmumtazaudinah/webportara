<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\RevisionController;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/projects', function () {
    return view('projects');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/booking', function () {
    return view('booking');
})->name('booking');

Route::get('/cek-booking', function () {
    return view('cek-booking');
})->name('cek booking');

Route::get('/admin/bookings', [BookingController::class, 'index'])->name('admin.bookings');

Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

Route::get('/booking/{kode}', [BookingController::class, 'show']);

Route::post('/admin/bookings/{id}', [BookingController::class, 'update'])->name('admin.booking.update');

Route::get('/cek-booking', [BookingController::class, 'cek'])->name('cek.booking');

Route::resource('/revisions', RevisionController::class);