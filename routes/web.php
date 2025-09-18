<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Protected routes (only for authenticated users)
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Activities
    Route::get('/activities', [DashboardController::class, 'activities'])->name('activities.index');
    Route::get('/activities/create', [DashboardController::class, 'create'])->name('activities.create');
    Route::post('/activities', [DashboardController::class, 'store'])->name('activities.store');
    Route::patch('/activities/{activity}', [DashboardController::class, 'update'])->name('activities.update');
    Route::delete('/activities/{id}', [DashboardController::class, 'destroy'])->name('activities.destroy');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports', [ReportController::class, 'generate'])->name('reports.generate');


});

require __DIR__.'/auth.php';
