<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Landing\HomeController;
use App\Http\Controllers\Web\Landing\AppointmentController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/sitemap.xml', function () {
    return response()->view('sitemap')->header('Content-Type', 'text/xml');
});

// Unified Dashboard Redirect
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif (auth()->user()->role === 'doctor') {
        return redirect()->route('doctor.dashboard');
    }
    return redirect()->route('patient.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::prefix('appointment')->name('appointment.')->group(function () {
    Route::get('/book', [AppointmentController::class, 'create'])->name('create');
    Route::post('/book', [AppointmentController::class, 'store'])->name('store');
    Route::get('/status', [AppointmentController::class, 'status'])->name('status');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/doctor.php';
require __DIR__.'/patient.php';
