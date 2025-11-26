<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\StudentWebController;
use App\Http\Controllers\Web\StaffWebController;
use App\Http\Controllers\Web\ClassController;
use App\Http\Controllers\Web\SectionController;
use App\Http\Controllers\Web\SubjectController;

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
    
    // Staff routes
    Route::get('/staff/data', [StaffWebController::class, 'getData'])->name('staff.data');
    Route::resource('staff', StaffWebController::class);
    
    // Master Data routes
    Route::get('/classes/data', [ClassController::class, 'getData'])->name('classes.data');
    Route::resource('classes', ClassController::class);
    
    Route::get('/sections/data', [SectionController::class, 'getData'])->name('sections.data');
    Route::resource('sections', SectionController::class);
    
    Route::get('/subjects/data', [SubjectController::class, 'getData'])->name('subjects.data');
    Route::resource('subjects', SubjectController::class);
});
