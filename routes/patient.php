<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Patient\DashboardController;
use App\Http\Controllers\Web\Patient\AppointmentController;
use App\Http\Controllers\Web\Patient\MedicalRecordController;
use App\Http\Controllers\Web\Patient\BillingController;
use App\Http\Controllers\Web\Patient\PrescriptionController;

Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('appointments')->name('appointments.')->group(function () {
        Route::get('/', [AppointmentController::class, 'index'])->name('index');
        Route::get('/book', [AppointmentController::class, 'create'])->name('create');
        Route::post('/book', [AppointmentController::class, 'store'])->name('store');
    });

    Route::prefix('medical-records')->name('medical-records.')->group(function () {
        Route::get('/', [MedicalRecordController::class, 'index'])->name('index');
    });

    Route::prefix('billing')->name('billing.')->group(function () {
        Route::get('/', [BillingController::class, 'index'])->name('index');
    });

    Route::prefix('prescriptions')->name('prescriptions.')->group(function () {
        Route::get('/', [PrescriptionController::class, 'index'])->name('index');
        Route::get('/{prescription}', [PrescriptionController::class, 'show'])->name('show');
    });
});
