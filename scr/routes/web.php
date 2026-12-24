<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('welcome'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tra cứu cố vấn & khung giờ
    Route::get('/advisors', [AdvisorController::class, 'index'])->name('advisors.index');
    Route::get('/advisors/{advisor}', [AdvisorController::class, 'show'])->name('advisors.show');

    // Lịch hẹn
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create/{advisor}', [AppointmentController::class, 'create'])
        ->middleware('role:student')->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->middleware('role:student')->name('appointments.store');
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{appointment}/approve', [AppointmentController::class, 'approve'])
        ->middleware('role:lecturer,admin')->name('appointments.approve');
    Route::post('/appointments/{appointment}/reject', [AppointmentController::class, 'reject'])
        ->middleware('role:lecturer,admin')->name('appointments.reject');
    Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])
        ->middleware('role:lecturer,admin')->name('appointments.complete');
    Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])
        ->name('appointments.cancel');

    // Khung giờ rảnh
    Route::get('/availabilities', [AvailabilityController::class, 'index'])
        ->middleware('role:lecturer,admin')->name('availabilities.index');
    Route::post('/availabilities', [AvailabilityController::class, 'store'])
        ->middleware('role:lecturer,admin')->name('availabilities.store');
    Route::delete('/availabilities/{availability}', [AvailabilityController::class, 'destroy'])
        ->middleware('role:lecturer,admin')->name('availabilities.destroy');

    // Quản trị
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/advisors', [AdminController::class, 'advisors'])->name('advisors');
        Route::post('/advisors', [AdminController::class, 'storeAdvisor'])->name('advisors.store');
        Route::post('/advisors/{advisor}/toggle', [AdminController::class, 'toggleAdvisor'])->name('advisors.toggle');

        Route::get('/topics', [AdminController::class, 'topics'])->name('topics');
        Route::post('/topics', [AdminController::class, 'storeTopic'])->name('topics.store');
        Route::delete('/topics/{topic}', [AdminController::class, 'destroyTopic'])->name('topics.destroy');

        Route::get('/backups', [BackupController::class, 'index'])->name('backups');
        Route::post('/backups', [BackupController::class, 'backup'])->name('backups.backup');
        Route::post('/backups/restore', [BackupController::class, 'restore'])->name('backups.restore');
        Route::get('/backups/{fileName}/download', [BackupController::class, 'download'])->name('backups.download');
    });
});
