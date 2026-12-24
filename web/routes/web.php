<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\WebhookSinkController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:phone-code');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:phone-code');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/schedule', [ScheduleController::class, 'edit'])->name('schedule.edit');
    Route::put('/schedule', [ScheduleController::class, 'update'])->name('schedule.update');

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
});

// Публичная ссылка на календарь администратора.
Route::get('/c/{schedule:slug}', [CalendarController::class, 'show'])->name('calendar.show');
Route::post('/c/{schedule:slug}', [CalendarController::class, 'book'])->name('calendar.book')->middleware('throttle:phone-code');

// Имитация внешней системы для webhook-ов.
Route::post('/webhook-sink', [WebhookSinkController::class, 'store'])->name('webhooks.store')->middleware('throttle:webhook-sink');
Route::get('/webhooks', [WebhookSinkController::class, 'index'])->name('webhooks.index');
