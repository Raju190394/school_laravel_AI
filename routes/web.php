<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\StudentWebController;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [App\Http\Controllers\Web\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\Web\ProfileController::class, 'update'])->name('profile.update');

    // DataTables endpoint for Blade UI
    Route::get('/students/data', [StudentWebController::class, 'getData'])->name('students.data');
    // Alias for frontend DataTables (allows /api/students to serve the same JSON)
    Route::get('/api/students', [StudentWebController::class, 'getData'])->name('students.api');
    Route::resource('students', StudentWebController::class);
});
