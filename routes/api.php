<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MobileAppointmentController;

Route::get('/mobile-appointments', [MobileAppointmentController::class, 'index']);
Route::post('/mobile-appointments', [MobileAppointmentController::class, 'store']);
Route::get('/mobile-appointments/{id}', [MobileAppointmentController::class, 'show']);
Route::put('/mobile-appointments/{id}/status', [MobileAppointmentController::class, 'updateStatus']);