<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\KolamController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('home'));

Route::get('/kolam', [KolamController::class, 'index']);
Route::get('/kolam/{kolam}', [KolamController::class, 'show']);

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// BOOKING (WAJIB LOGIN)
Route::post('/booking', [BookingController::class, 'store'])->middleware('auth');

// RIWAYAT
Route::middleware('auth')->group(function () {
    Route::get('/my-booking', [BookingController::class, 'myBooking']);
});