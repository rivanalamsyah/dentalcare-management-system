<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\Admin\AppointmentController;
use App\Http\Controllers\Web\Admin\ReportController;
use App\Http\Controllers\Web\Admin\UserController;
use App\Http\Controllers\Web\Admin\InventoryController;
use App\Http\Controllers\Web\Admin\InvoiceController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('doctors', \App\Http\Controllers\Web\Admin\DoctorController::class);
    Route::resource('patients', \App\Http\Controllers\Web\Admin\PatientController::class);
    Route::resource('appointments', AppointmentController::class);
    
    // Added based on Sidebar
    Route::resource('users', UserController::class);
    Route::resource('inventory', InventoryController::class);
    Route::resource('invoices', InvoiceController::class);
    Route::resource('prescriptions', \App\Http\Controllers\Web\Admin\PrescriptionController::class);

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
        Route::get('/appointments', [ReportController::class, 'appointments'])->name('appointments');
        Route::get('/inventory', [ReportController::class, 'inventory'])->name('inventory');
    });
});
