<?php

use App\Http\Controllers\QueueController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\PatientHistoryController;
use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', [QueueController::class, 'home']);

// Queue Management
Route::get('/queues/{department}', [QueueController::class, 'department'])->name('queues.department');
Route::post('/queues', [QueueController::class, 'store'])->name('queues.store');
Route::delete('/queues/{id}', [QueueController::class, 'destroy'])->name('queues.destroy');

Route::post('/queues/transfer', [QueueController::class, 'transfer'])
    ->name('queues.transfer');

// Statistics
Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics');
Route::get('/statistics/export', [StatisticsController::class, 'export'])->name('statistics.export');

// Monitor Display
Route::get('/monitor', [QueueController::class, 'monitor'])->name('monitor');

// Patient History Routes
Route::get('/history', [PatientHistoryController::class, 'index'])->name('history.index');
Route::get('/history/patient/{patientName}', [PatientHistoryController::class, 'showPatient'])->name('history.patient');
Route::get('/history/export', [PatientHistoryController::class, 'export'])->name('history.export');
Route::get('/history/chart-data', [PatientHistoryController::class, 'getDailyChartData'])->name('history.chart-data');
Route::get('/history/department-stats', [PatientHistoryController::class, 'getDepartmentStats'])->name('history.dept-stats');
Route::get('/history/search', [PatientHistoryController::class, 'search'])->name('history.search');

// Web page for viewing mobile appointments (ADMIN VIEW)
Route::get('/mobile-appointments', function () {
    return view('mobile-appointments');
})->name('mobile-appointments');