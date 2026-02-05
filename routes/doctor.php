<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Doctor\ScheduleController;
use App\Http\Controllers\Web\Doctor\MedicalRecordController;
use App\Http\Controllers\Web\Doctor\PatientController;

Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Web\Doctor\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
    
    // Added Patients Index
    Route::resource('patients', PatientController::class);

    Route::prefix('patients/{patient}')->name('patients.')->group(function () {
        Route::resource('medical-records', MedicalRecordController::class);
    });

    Route::resource('prescriptions', \App\Http\Controllers\Web\Doctor\PrescriptionController::class);
});
