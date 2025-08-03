<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth routes (login/register)
Auth::routes();

// Routes for authenticated users
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    Route::get('/consultants', [AppointmentController::class, 'listConsultants'])->name('consultants.list');
    Route::get('/consultants/{id}', [AppointmentController::class, 'showConsultant'])->name('consultants.show');

    Route::post('/appointments', [AppointmentController::class, 'book'])->name('appointments.book');
    Route::post('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
});
